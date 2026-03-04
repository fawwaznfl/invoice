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

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>No Pesanan</th>
                            <th>Perusahaan</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $order->no_pesanan }}
                            </td>

                            <td>
                                {{ $order->company->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $order->nama_pembeli }}
                            </td>

                            <td class="fw-bold text-success">
                                Rp {{ number_format($order->sub_total, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $order->nama_status }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y') }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    {{-- Detail --}}
                                    <a href="{{ route('orders.show', $order->id) }}"
                                    class="btn btn-sm btn-outline-dark">
                                    Detail
                                    </a>

                                    {{-- Link Tracking --}}
                                    <div class="input-group input-group-sm" style="max-width: 170px;">

                                        <div class="form-control bg-light"
                                            style="cursor:pointer;"
                                            onclick="copyTracking('{{ route('orders.public', $order->no_pesanan) }}')">
                                            Link Tracking
                                        </div>
                                        <button class="btn btn-outline-primary"
                                                type="button"
                                                onclick="copyTracking('{{ route('orders.public', $order->no_pesanan) }}')">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>

                                    <a href="{{ route('orders.invoice', $order->id) }}"
                                        class="btn btn-sm btn-success">
                                        Invoice
                                    </a>

                                </div>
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