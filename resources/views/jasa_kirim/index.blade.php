@extends('layouts.app')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Jasa Kirim</h2>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <div class="d-grid d-md-inline-flex gap-2">
                    <a href="{{ route('jasa-kirim.create') }}" 
                    class="btn btn-primary px-3 py-2">
                        + Tambah Jasa Kirim
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <h6 class="fw-semibold mb-3">Daftar Jasa Kirim</h6>

            {{-- SEARCH --}}
            <div class="row mb-4 g-2">

                <div class="col-12 col-md-4">
                    <input type="text"
                        class="form-control live-search"
                        data-url="{{ route('jasa-kirim.index') }}"
                        placeholder="Cari jasa kirim...">
                </div>

                @auth
                    @if(auth()->user()->dashboard_type === 'superadmin')
                        <div class="col-12 col-md-3">
                            <select class="form-select live-filter"
                                    data-url="{{ route('jasa-kirim.index') }}">
                                <option value="">Semua Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endauth

            </div>

            {{-- TABLE --}}
            <div id="table-data">
                @include('jasa_kirim.partials.table')
            </div>

            {{-- PAGINATION --}}
            <div class="col-12 col-md-6 text-md-end">
                {{ $jasaKirims->links() }}
            </div>

        </div>
    </div>

</div>

@endsection