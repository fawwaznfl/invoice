@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="bg-white rounded-4 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Company Profile</h4>
        </div>

    <form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data">

    @csrf
        @method('PUT')
            <div class="row">
                <div class="col-md-3 text-center">

        @if($company->logo)
                <img src="{{ asset('storage/'.$company->logo) }}"
                class="img-fluid rounded mb-3" width="150">
            @else
                <i class="bi bi-building fs-1 text-muted"></i>
            
        @endif

        <input type="file" name="logo" class="form-control mt-2">

    </div>
    <div class="col-md-9">
        <div class="mb-3">
            <label class="form-label">Nama Company</label>
            <input type="text" name="nama" class="form-control"
                value="{{ $company->nama }}">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control">{{ $company->alamat }}</textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control"
                value="{{ $company->telepon }}">    
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ $company->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Website</label>
            <input type="text" name="website" class="form-control"
            value="{{ $company->website }}">
        </div>
        
        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Update Company
        </button>

      </div>
    </div>
  </form>
</div>
</div>

@endsection