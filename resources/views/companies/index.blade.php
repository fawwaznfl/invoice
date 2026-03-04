@extends('layouts.app')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">

        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Perusahaan</h2>
            </div>
            <div class="col-12 col-md-6 text-md-end">
                <div class="d-grid d-md-inline-flex gap-2">
                    <a href="{{ route('companies.create') }}" 
                        class="btn btn-primary px-3 py-2">
                            + Tambah
                     </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <h6 class="fw-semibold mb-3">Daftar Perusahaan</h6>

            {{-- SEARCH --}}
            <form method="GET" action="{{ route('companies.index') }}" id="search-form">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <input type="text"
                            class="form-control live-search"
                            data-url="{{ route('companies.index') }}"
                            placeholder="Cari Perusahaan...">
                    </div>
                </div>
            </form>

            {{-- TABLE --}}
            <div id="table-data">
                @include('companies.partials.table')
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $companies->links() }}
            </div>

        </div>
    </div>

</div>

@endsection