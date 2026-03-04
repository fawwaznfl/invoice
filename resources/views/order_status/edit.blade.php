@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Edit Order Status</h4>

            <a href="{{ route('order-status.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" 
                  action="{{ route('order-status.update', $order_status->id) }}">
                @csrf
                @method('PUT')

                <!-- Company -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Perusahaan</label>
                    <select name="company_id" class="form-select" required>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ $order_status->company_id == $company->id ? 'selected' : '' }}>
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @php
                    $fields = [
                        1 => 'progres_pertama',
                        2 => 'progres_kedua',
                        3 => 'progres_ketiga',
                        4 => 'progres_keempat',
                        5 => 'progres_kelima',
                        6 => 'progres_keenam',
                        7 => 'progres_ketujuh',
                        8 => 'progres_kedelapan',
                        9 => 'progres_kesembilan',
                        10 => 'progres_kesepuluh',
                    ];
                @endphp

                @foreach($fields as $i => $field)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Progres {{ $i }}
                        </label>
                        <input type="text"
                               name="{{ $field }}"
                               class="form-control"
                               value="{{ old($field, $order_status->$field) }}"
                               {{ $i == 1 ? 'required' : '' }}>
                    </div>
                @endforeach

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection