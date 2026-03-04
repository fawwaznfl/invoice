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

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Perusahaan</th>
                            <th>Daftar Progres</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statuses as $status)
                        <tr>
                            <td class="text-muted">
                                {{ $loop->iteration }}
                            </td>

                            <td class="fw-semibold">
                                {{ $status->company->nama ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">

                                    @for($i = 1; $i <= 10; $i++)
                                        @php
                                            $field = [
                                                1 => 'progres_pertama',
                                                2 => 'progres_kedua',
                                                3 => 'progres_ketiga',
                                                4 => 'progres_keempat',
                                                5 => 'progres_kelima',
                                                6 => 'progres_keenam',
                                                7 => 'progres_ketujuh',
                                                8 => 'progres_kedelapan',
                                                9 => 'progres_kesembilan',
                                                10 => 'progres_kesepuluh'
                                            ][$i];
                                        @endphp

                                        @if(!empty($status->$field))
                                            <span class="badge bg-light text-dark border px-3 py-2">
                                                {{ $i }}. {{ $status->$field }}
                                            </span>
                                        @endif
                                    @endfor

                                </div>
                            </td>
                            
                            <td>
                                <a href="{{ route('order-status.edit', $status->id) }}"
                                class="btn btn-sm btn-warning rounded-pill px-2">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @endif

        </div>
    </div>

</div>
@endsection