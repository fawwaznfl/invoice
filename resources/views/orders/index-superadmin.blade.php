@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Daftar Order</h2>
            </div>

        </div>
    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            @if($orders->count() == 0)
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Belum ada order</p>
                </div>
            @else

            {{-- SEARCH --}}
            <div class="col-12 col-md-4">
                <input type="text"
                    class="form-control live-search"
                    data-url="{{ route('orders.index') }}"
                    placeholder="Cari no pesanan / pembeli...">
            </div>

            <div id="table-data">
                @include('orders.partials.table')
            </div>

            @endif

        </div>
    </div>

</div>
@endsection