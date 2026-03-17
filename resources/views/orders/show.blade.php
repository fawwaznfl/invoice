@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 class="fw-bold mb-1">Detail Order</h3>
                <div class="text-muted">
                    No Pesanan: <span class="fw-semibold">{{ $order->no_pesanan }}</span>
                </div>
            </div>

            @if($order->bukti_transfer)
                <div class="mt-4">
                    <div class="d-flex align-items-center border rounded p-2">
                        <div class="fw-semibold me-4">
                            Bukti Transfer
                        </div>
                        <div class="d-flex gap-2 ms-auto">
                            <a href="{{ asset('storage/'.$order->bukti_transfer) }}"
                            download
                            class="btn btn-success btn-sm">
                            ⬇ Download
                            </a>
                            <button
                                class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalBuktiTransfer">
                                🔍 Lihat
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            @if($order->bukti_transfer)
                <div class="modal fade" id="modalBuktiTransfer" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Bukti Transfer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/'.$order->bukti_transfer) }}" class="img-fluid rounded">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <span class="badge bg-primary fs-6">
                {{ $order->nama_status }}
            </span>

            @if($order->note)
                <div class="mt-4">
                    <strong>{{ $order->note->category_note }}</strong><br>
                    {{ $order->note->catatan }}
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">

        {{-- INFORMASI PEMBELI --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Informasi Pembeli</h5>

                    <p><strong>Nama:</strong> {{ $order->nama_pembeli }}</p>
                    <p><strong>Telepon:</strong> {{ $order->telepon ?? '-' }}</p>
                    <p><strong>Alamat:</strong><br>{{ $order->alamat }}</p>
                    <p><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran ?? '-' }}</p>
                    <p><strong>Jasa Kirim:</strong> {{ $order->jasa_kirim ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- INFORMASI PERUSAHAAN --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Informasi Order</h5>

                    <p><strong>Perusahaan:</strong> {{ $order->company->nama ?? '-' }}</p>
                    <p><strong>Divisi:</strong> {{ $order->divisi->nama ?? '-' }}</p>
                    <p><strong>Penjual:</strong> {{ $order->nama_penjual }}</p>
                    <p><strong>Tanggal:</strong>
                        {{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- PRODUK --}}
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Produk</h5>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Ukuran</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td class="fw-semibold">
                                {{ $item->nama_produk }}
                                @if($item->catatan_produk)
                                    <div class="text-muted small">
                                        <strong>Catatan Produk:</strong> {{ $item->catatan_produk }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $item->ukuran ?? '-' }}</td>
                            <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                            <td>{{ $item->qty }}</td>
                            <td class="fw-semibold text-success">
                                Rp {{ number_format($item->subtotal,0,',','.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <h4 class="fw-bold">
                    Total: 
                    <span class="text-success">
                        Rp {{ number_format($order->sub_total,0,',','.') }}
                    </span>
                </h4>
            </div>

        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

</div>

@if($order->foto_pengiriman && $order->foto_penerimaan)

<div class="card shadow-sm border-0 rounded-4 mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Bukti Pengiriman</h5>

        <div class="row">

            {{-- FOTO PENGIRIMAN --}}
            <div class="col-md-6 text-center">
                <div class="fw-semibold mb-2">
                    Foto Saat Dikirim
                </div>

                <img src="{{ asset('storage/'.$order->foto_pengiriman) }}"
                     class="img-fluid rounded shadow-sm"
                     style="max-height:300px">

            </div>

            {{-- FOTO PENERIMAAN --}}
            <div class="col-md-6 text-center">
                <div class="fw-semibold mb-2">
                    Foto Saat Diterima
                </div>

                <img src="{{ asset('storage/'.$order->foto_penerimaan) }}"
                     class="img-fluid rounded shadow-sm"
                     style="max-height:300px">

            </div>

        </div>

    </div>
</div>

@endif
@endsection


