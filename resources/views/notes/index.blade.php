@extends('layouts.app')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Notes</h2>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <div class="d-grid d-md-inline-flex gap-2">
                    <a href="{{ route('notes.create') }}" 
                       class="btn btn-primary px-3 py-2">
                        + Tambah Note
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <h6 class="fw-semibold mb-3">Daftar Notes</h6>

            {{-- TABLE --}}
            <div id="table-data">
                @include('notes.partials.table')
            </div>

            {{-- PAGINATION --}}
            <div class="col-12 col-md-6 text-md-end">
                {{ $notes->links() }}
            </div>

        </div>
    </div>

</div>

@endsection