@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- HEADER -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h3 class="fw-bold mb-1">👋 Selamat Datang, {{ auth()->user()->name }}</h3>
        <p class="text-muted mb-0">
            Kelola order, perusahaan, dan aktivitas bisnis Anda dengan mudah.
        </p>
    </div>


    <!-- STATISTICS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Order</p>
                            <h4 class="fw-bold mb-0">{{ $totalOrders ?? 0 }}</h4>
                        </div>
                        <div class="fs-2 text-primary">
                            📦
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Perusahaan</p>
                            <h4 class="fw-bold mb-0">{{ $totalCompanies ?? 0 }}</h4>
                        </div>
                        <div class="fs-2 text-success">
                            🏢
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Divisi</p>
                            <h4 class="fw-bold mb-0">{{ $totalDivisi ?? 0 }}</h4>
                        </div>
                        <div class="fs-2 text-warning">
                            🧑‍💼
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pegawai</p>
                            <h4 class="fw-bold mb-0">{{ $totalPegawai ?? 0 }}</h4>
                        </div>
                        <div class="fs-2 text-danger">
                            👥
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- QUICK ACTION -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">⚡ Quick Action</h5>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('orders.create') }}" class="btn btn-primary rounded-pill px-4">
                    + Tambah Order
                </a>

                <a href="{{ route('companies.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                    Kelola Perusahaan
                </a>

                <a href="{{ route('pegawai.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                    Kelola Pegawai
                </a>

                <a href="{{ route('divisi.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                    Kelola Divisi
                </a>

            </div>

        </div>
    </div>

</div>
@endsection