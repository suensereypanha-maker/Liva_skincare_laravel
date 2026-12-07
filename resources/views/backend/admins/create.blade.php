@extends('backend.layouts.app')

@section('title', 'Create Admin — LIVA')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Create Admin</h4>

            <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>

        <form action="{{ route('admin.admins.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- Admin Information --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0">Admin Information</h6>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md-6 d-none">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        placeholder="Enter full name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username"
                                        class="form-control @error('username') is-invalid @enderror"
                                        value="{{ old('username') }}" placeholder="Enter username">
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="Enter email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
                                        placeholder="Enter phone number">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Confirm password">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                                        <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                                        <option value="Other" @selected(old('gender') === 'Other')>Other</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Role <span class="text-danger">*</span></label>
                                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}" @selected(old('role') === $role->name)>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" rows="3" class="form-control" placeholder="Enter address">{{ old('address') }}</textarea>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profile & Status --}}
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0">Profile Avatar</h6>
                        </div>

                        <div class="card-body">
                            <label class="form-label">Upload Avatar</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">

                            <small class="text-muted">
                                JPG, PNG or WEBP.
                            </small>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <label for="status" class="form-label fw-semibold mb-1">
                                        Account Status
                                    </label>
                                    <div class="text-muted small">
                                        Enable or disable this admin account.
                                    </div>
                                </div>

                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input " type="checkbox" role="switch" id="status"
                                        name="status" value="1" @checked(old('status', 1))>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="{{ route('admin.admins.index') }}" class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Create Admin
                </button>
            </div>

        </form>
    </div>
@endsection
