@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Note</h4>

            <a href="{{ route('notes.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Tambah Note</h6>

            <form method="POST" action="{{ route('notes.store') }}">
                @csrf

                {{-- PERUSAHAAN (SUPER ADMIN SAJA) --}}
                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Perusahaan</label>
                            <select name="company_id" class="form-select">
                                <option value="">Pilih Perusahaan</option>

                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->nama }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    @endif
                @endauth

                {{-- CATEGORY --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Category Note</label>

                    <select name="category_note" class="form-select" required>
                        <option value="">Pilih Category</option>
                        <option value="Note">Note</option>
                        <option value="Term and Condition">Term and Condition</option>
                        <option value="Disclaimer">Disclaimer</option>
                        <option value="Acceptance">Acceptance</option>
                    </select>
                </div>

                {{-- CATATAN --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan</label>

                    <textarea name="catatan"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan isi catatan"></textarea>
                </div>

                {{-- BUTTON --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection