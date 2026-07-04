<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmins   = Admin::count();
        $totalProducts = Product::count();
        $totalOrders   = Order::count();

        // Total revenue dari order yang sudah paid
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total') ?? 0;

        // Data chart penjualan per bulan (6 bulan terakhir)
        $monthlySales = Order::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw('SUM(total) as total')
        )
            ->where('status', '!=', 'cancelled')
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->limit(6)
            ->get();

        $chartMonths = [];
        $chartSales  = [];

        if ($monthlySales->isEmpty()) {
            for ($i = 5; $i >= 0; $i--) {
                $chartMonths[] = date('M Y', strtotime("-{$i} months"));
                $chartSales[]  = 0;
            }
        } else {
            foreach ($monthlySales as $sale) {
                $chartMonths[] = date('M Y', strtotime($sale->month . '-01'));
                $chartSales[]  = (float) $sale->total;
            }
        }

        // Data chart order status
        $orderStatusData = [
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'completed'  => Order::where('status', 'completed')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        $statusLabels = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        $statusColors = ['#ffc107', '#17a2b8', '#0d6efd', '#28a745', '#dc3545'];
        $statusData   = array_values($orderStatusData);

        $recentOrders   = Order::with('orderItems')->latest()->take(5)->get();
        $topProducts    = Product::orderBy('id', 'DESC')->take(5)->get();
        $recentProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'totalAdmins',
            'recentOrders',
            'topProducts',
            'recentProducts',
            'chartMonths',
            'chartSales',
            'statusLabels',
            'statusColors',
            'statusData',
            'orderStatusData'
        ));
    }
}
