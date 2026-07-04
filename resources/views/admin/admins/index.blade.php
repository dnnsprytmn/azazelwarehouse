@extends('layouts.admin')

@section('title', 'Admin Management')

@section('content')
    <div class="container-fluid px-4">

        {{-- Page header --}}
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Admin Management</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Admins</li>
                    </ol>
                </nav>
            </div>
            @if (Auth::guard('admin')->user()->role !== 'staff')
                <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Add New Admin
                </a>
            @endif
        </header>

        {{-- Admins table --}}
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-users-cog me-1" aria-hidden="true"></i> Admins List
                    <span class="badge bg-primary ms-1">{{ $totalAdmins }}</span>
                </span>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th width="56">Avatar</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $admin)
                                @php
                                    $me = Auth::guard('admin')->user();
                                    $isStaff = $me->role === 'staff';
                                    $isSelf = $admin->id === $me->id;
                                @endphp
                                <tr>
                                    <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="admin-avatar {{ $isSelf ? 'self' : '' }}"
                                            aria-label="{{ $admin->name }} avatar" role="img">
                                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $admin->name }}
                                            @if ($isSelf)
                                                <span class="badge bg-success ms-1">You</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $admin->email }}" class="text-decoration-none">
                                            {{ $admin->email }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="role-badge role-{{ $admin->role }}">
                                            {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <time datetime="{{ $admin->created_at->toISOString() }}">
                                            {{ $admin->created_at->locale('id')->isoFormat('D MMM YYYY') }}
                                        </time>
                                    </td>
                                    <td class="text-center">
                                        @if ($isStaff || $isSelf)
                                            <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="{{ $isSelf ? 'Edit via Profile' : 'Staff cannot edit admins' }}">
                                                <i class="fas fa-lock" aria-hidden="true"></i>
                                            </button>
                                            @if ($isSelf)
                                                <a href="{{ route('admin.profile.edit') }}"
                                                    class="btn btn-sm btn-outline-primary" title="Edit your profile">
                                                    <i class="fas fa-user-edit" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        @else
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('admin.admins.edit', $admin) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST"
                                                    onsubmit="return confirm('Hapus admin {{ addslashes($admin->name) }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete">
                                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No admins found</h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($admins->hasPages())
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing {{ $admins->firstItem() }}–{{ $admins->lastItem() }} of {{ $admins->total() }}
                    </small>
                    {{ $admins->links('pagination::bootstrap-5') }}
                </footer>
            @endif
        </div>

    </div>
@endsection
