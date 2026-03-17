@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Order Status</h2>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <div class="d-grid d-md-inline-flex gap-2">
                    @if($canCreate)
                        <a href="{{ route('order-status.create') }}" 
                        class="btn btn-primary px-3 py-2">
                            + Order Status
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            @if($statuses->count() == 0)
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Belum ada konfigurasi status</p>
                </div>
            @else

            {{-- SEARCH --}}
            <div class="row mb-4 g-2">
                <div class="col-12 col-md-4">
                    <input type="text"
                        class="form-control live-search"
                        data-url="{{ route('order-status.index') }}"
                        placeholder="Cari perusahaan...">
                </div>
            </div>

            <div id="table-data">
                @include('order_status.partials.table')
            </div>
          </div>

            @endif

        </div>
    </div>

</div>
@endsection