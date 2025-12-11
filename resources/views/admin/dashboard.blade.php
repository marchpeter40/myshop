@extends('layouts.app')

@section('content')
<style>
    .dashboard-title {
        font-weight: 700;
        letter-spacing: .5px;
        font-size: 1.8rem;
    }

    .stat-card {
        border-radius: 18px;
        padding: 22px;
        transition: 0.3s;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }

    .stat-icon {
        font-size: 42px;
        margin-bottom: 10px;
        color: #111;
    }

    .stat-number {
        font-size: 2.4rem;
        font-weight: 700;
        color: #000;
        margin: 0;
        line-height: 1;
    }

    /* TABLE STYLING */
    .table-modern thead {
        background: #111;
        color: white;
        border-radius: 12px;
    }
    .table-modern tbody tr:hover {
        background: rgba(0,0,0,0.04);
        transition: 0.2s;
    }
    .badge-status {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: .85rem;
    }
</style>

<div class="container-fluid">

    <h2 class="dashboard-title mb-4">Admin Dashboard</h2>

    <!--  STAT CARDS  -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5 class="mb-1">Users</h5>
                <p class="stat-number">{{ $usersCount }}</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-dark btn-sm mt-3">Manage</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h5 class="mb-1">Products</h5>
                <p class="stat-number">{{ $productsCount }}</p>
                <a href="{{ route('admin.products.index') }}" class="btn btn-dark btn-sm mt-3">Manage</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
                <h5 class="mb-1">Orders</h5>
                <p class="stat-number">{{ $ordersCount }}</p>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-dark btn-sm mt-3">Manage</a>
            </div>
        </div>

    </div>

    <!-- RECENT ORDERS TABLE -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Recent Orders</h4>

        <div class="table-responsive">
            <table class="table table-modern table-borderless align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($recentOrders as $o)
                    <tr>
                        <td>{{ $o->id }}</td>
                        <td>{{ $o->user?->name }}</td>
                        <td>₱{{ number_format($o->total, 2) }}</td>
                        <td>
                            <span class="badge-status bg-dark text-white">
                                {{ ucfirst($o->status) }}
                            </span>
                        </td>
                        <td>{{ $o->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
