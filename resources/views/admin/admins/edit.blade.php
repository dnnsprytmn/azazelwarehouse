@extends('layouts.admin')

@section('title', 'Edit Admin — ' . $admin->name)

@section('content')
    <div class="container-fluid px-4">

        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Edit Admin</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.admins.index') }}">Admins</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit: {{ $admin->name }}</li>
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
                        <i class="fas fa-user-edit me-2" aria-hidden="true"></i>Edit: {{ $admin->name }}
                    </header>
                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.admins.update', $admin) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            {{-- Personal Info --}}
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="name" class="form-label">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $admin->name) }}" required
                                        autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="email" class="form-label">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Role --}}
                            <div class="mb-3">
                                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role"
                                    name="role" required>
                                    @foreach (['super_admin' => 'Super Admin', 'admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ old('role', $admin->role) === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            {{-- Change Password --}}
                            <section aria-labelledby="pw-heading" class="mb-4">
                                <h6 id="pw-heading" class="text-muted small fw-bold mb-1">
                                    <i class="fas fa-key me-2" aria-hidden="true"></i>Change Password
                                </h6>
                                <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengubah password.</p>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="password" class="form-label">New Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password" placeholder="Min. 6 characters"
                                            autocomplete="new-password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="password_confirmation"
                                            name="password_confirmation" placeholder="Repeat new password"
                                            autocomplete="new-password">
                                    </div>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1" aria-hidden="true"></i> Save Changes
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
