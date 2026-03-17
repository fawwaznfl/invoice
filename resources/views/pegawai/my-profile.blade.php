@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-0">Company Profile</h4>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" 
                action="{{ route('profile.update') }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <!-- FOTO PROFIL -->
                    <div class="col-md-3 text-center mb-4">
                        <img src="{{ auth()->user()->photo_url }}"
                            class="rounded-circle shadow-sm mb-3"
                            width="120"
                            height="120"
                            style="object-fit: cover;"
                            id="previewImage">

                        <div class="mb-2">
                            <input type="file"
                                name="photo"
                                class="form-control"
                                accept="image/*"
                                onchange="previewPhoto(event)">
                        </div>

                        <h6 class="fw-semibold mb-0">
                            {{ auth()->user()->name }}
                        </h6>
                        <small class="text-muted">
                            {{ auth()->user()->dashboard_type }}
                        </small>
                    </div>

                    <!-- FORM DATA -->
                    <div class="col-md-9">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ auth()->user()->name }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       value="{{ auth()->user()->username }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ auth()->user()->email }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Telepon</label>
                                <input type="text"
                                       name="telepon"
                                       class="form-control"
                                       value="{{ auth()->user()->telepon }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Pilih Gender</option>
                                    <option value="Laki-laki"
                                        {{ auth()->user()->gender == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="Perempuan"
                                        {{ auth()->user()->gender == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Divisi</label>
                                <select name="divisi_id" class="form-select">
                                    <option value="">Pilih Divisi</option>
                                    @foreach($divisis as $divisi)
                                        <option value="{{ $divisi->id }}"
                                            {{ auth()->user()->divisi_id == $divisi->id ? 'selected' : '' }}>
                                            {{ $divisi->nama_divisi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="alamat"
                                          class="form-control"
                                          rows="3">{{ auth()->user()->alamat }}</textarea>
                            </div>

                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary px-4">
                                Update Profile
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection