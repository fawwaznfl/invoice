@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h2 class="fw-bold mb-0">Daftar Invoice</h2>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            @if($orders->count() == 0)

                <div class="text-center py-5">
                    <i class="bi bi-receipt fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Belum ada invoice</p>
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
                            <th>Tanggal</th>
                            <th width="8%">Action</th>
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
                                {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <a href="{{ route('orders.invoice', $order->id) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-success">

                                    <i class="bi bi-printer"></i> Invoice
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