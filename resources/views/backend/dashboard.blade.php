@extends('backend.layouts.app')

@section('title', 'Admin Dashboard — LIVA')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="breadcrumb-link" href="#" data-page="dashboard">Home</a>
            </li>
            <li class="breadcrumb-divider">/</li>
            <li class="breadcrumb-item" aria-current="page">
                <a class="breadcrumb-link active" href="#">Dashboard</a>
            </li>
        </ol>
    </nav>

    <h3 class="mb-4">Dashboard</h3>

    <!-- Dashboard Cards -->
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-icon blue">
                    <i class="bi bi-people"></i>
                </div>
                <p>Total Users</p>
                <h2>1,250</h2>
                <span class="text-success">+12% this month</span>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-icon green">
                    <i class="bi bi-box-seam"></i>
                </div>
                <p>Total Products</p>
                <h2>350</h2>
                <span class="text-success">+8% this month</span>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-icon orange">
                    <i class="bi bi-cart3"></i>
                </div>
                <p>Total Orders</p>
                <h2>520</h2>
                <span class="text-success">+15% this month</span>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card">
                <div class="card-icon purple">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <p>Total Revenue</p>
                <h2>$8,500</h2>
                <span class="text-success">+20% this month</span>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="dashboard-card chart-card mt-4">
        <div class="chart-container">
            <canvas id="myChart"></canvas>
        </div>
    </div>

    <!-- Welcome -->
    <div class="dashboard-card welcome-card mt-4">
        <h5>Welcome to LIVA Admin</h5>
        <p class="text-secondary">Demo admin dashboard overview and statistics. Database integration will be added next.</p>
        <a href="{{ route('admin.login') }}" class="btn btn-primary">View Admin Login</a>
    </div>
@endsection
