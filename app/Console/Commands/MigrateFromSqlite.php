<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;

class MigrateFromSqlite extends Command
{
    protected $signature   = 'db:migrate-from-sqlite {--sqlite-path= : Path ke file SQLite (default: database/database.sqlite)}';
    protected $description = 'Pindahkan data dari SQLite ke MySQL';

    private array $tables = [
        'admins',
        'users',
        'products',
        'orders',
        'order_items',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'sessions',
        'migrations',
    ];

    public function handle(): int
    {
        $sqlitePath = $this->option('sqlite-path')
            ?? database_path('database.sqlite');

        if (!file_exists($sqlitePath)) {
            $this->error("File SQLite tidak ditemukan: {$sqlitePath}");
            return self::FAILURE;
        }

        $this->info("Source  : {$sqlitePath}");
        $this->info("Target  : MySQL — " . config('database.connections.mysql.database'));
        $this->newLine();

        // Koneksi SQLite via PDO langsung
        try {
            $sqlite = new PDO("sqlite:{$sqlitePath}");
            $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\Exception $e) {
            $this->error("Gagal koneksi SQLite: " . $e->getMessage());
            return self::FAILURE;
        }

        // Jalankan migrasi dulu jika belum ada tabel
        $this->info("Menjalankan migrasi MySQL...");
        $this->call('migrate', ['--force' => true]);
        $this->newLine();

        $totalMoved = 0;

        foreach ($this->tables as $table) {
            // Cek apakah tabel ada di SQLite
            $exists = $sqlite->query(
                "SELECT name FROM sqlite_master WHERE type='table' AND name='{$table}'"
            )->fetch();

            if (!$exists) {
                $this->line("  <fg=gray>SKIP</> {$table} (tidak ada di SQLite)");
                continue;
            }

            // Ambil data dari SQLite
            $rows = $sqlite->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                $this->line("  <fg=gray>SKIP</> {$table} (kosong)");
                continue;
            }

            // Skip tabel yang tidak perlu dipindah
            if (in_array($table, ['migrations', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'sessions'])) {
                $this->line("  <fg=gray>SKIP</> {$table} (system table)");
                continue;
            }

            try {
                // Truncate tabel MySQL dulu
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
                DB::table($table)->truncate();
                DB::statement('SET FOREIGN_KEY_CHECKS=1');

                // Insert dalam chunk 50
                $chunks = array_chunk($rows, 50);
                foreach ($chunks as $chunk) {
                    // Cast types yang perlu
                    $chunk = array_map(function ($row) use ($table) {
                        return $this->castRow($row, $table);
                    }, $chunk);

                    DB::table($table)->insert($chunk);
                }

                $count = count($rows);
                $totalMoved += $count;
                $this->line("  <fg=green>OK</> {$table} — {$count} baris");
            } catch (\Exception $e) {
                $this->error("  GAGAL {$table}: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("Selesai! Total {$totalMoved} baris dipindahkan ke MySQL.");
        $this->info("Silakan jalankan: php artisan config:clear");

        return self::SUCCESS;
    }

    /**
     * Cast tipe data yang berbeda antara SQLite dan MySQL
     */
    private function castRow(array $row, string $table): array
    {
        foreach ($row as $key => $value) {
            // Boolean: SQLite simpan 0/1, MySQL juga — aman
            // NULL string: tetap null
            if ($value === '') {
                $row[$key] = null;
            }

            // JSON fields: pastikan valid
            if (in_array($key, ['items']) && is_string($value) && !empty($value)) {
                $decoded = json_decode($value);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $row[$key] = null;
                }
            }
        }

        return $row;
    }
}
