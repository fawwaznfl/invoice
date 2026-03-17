@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- HEADER -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h3 class="fw-bold mb-1">
            👋 Selamat Datang, {{ auth()->user()->name }}
        </h3>
        <p class="text-muted mb-0">
            Berikut adalah task yang menjadi tanggung jawab Anda.
        </p>
    </div>

    <!-- STATISTICS -->
    <div class="row g-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Task</p>
                    <h4 class="fw-bold">{{ $totalTask }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Task Proses</p>
                    <h4 class="fw-bold text-warning">{{ $taskProses }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Task Pending</p>
                    <h4 class="fw-bold text-danger">{{ $taskPending }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Task Selesai</p>
                    <h4 class="fw-bold text-success">{{ $taskSelesai }}</h4>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection