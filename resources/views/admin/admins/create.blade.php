@extends('layouts.admin')

@section('title', 'Add New Admin')

@section('content')
    <div class="container-fluid px-4">

        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Add New Admin</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.admins.index') }}">Admins</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Back
            </a>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-user-plus me-2" aria-hidden="true"></i>Admin Information
                    </header>
                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
                                <strong>Please fix the errors below:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.admins.store') }}" method="POST" novalidate>
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="name" class="form-label">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name') }}" placeholder="Full name"
                                        required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="email" class="form-label">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}"
                                        placeholder="admin@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="password" class="form-label">
                                        Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Min. 6 characters" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="password_confirmation" class="form-label">
                                        Confirm Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" placeholder="Repeat password" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="role" class="form-label">
                                    Role <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role"
                                    name="role" required>
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>— Select Role —
                                    </option>
                                    @foreach ([
            'super_admin' => ['label' => 'Super Admin', 'desc' => 'Full access to all features'],
            'admin' => ['label' => 'Admin', 'desc' => 'Standard admin access'],
            'manager' => ['label' => 'Manager', 'desc' => 'Orders & customer management'],
            'staff' => ['label' => 'Staff', 'desc' => 'View-only access'],
        ] as $val => $cfg)
                                        <option value="{{ $val }}" {{ old('role') === $val ? 'selected' : '' }}>
                                            {{ $cfg['label'] }} — {{ $cfg['desc'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1" aria-hidden="true"></i> Create Admin
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
