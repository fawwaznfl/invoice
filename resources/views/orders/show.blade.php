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

            <div class="mt-3">
                <label class="form-label fw-semibold">Link Tracking:</label>

                <div class="input-group">
                    <input type="text" 
                        id="trackingLink"
                        class="form-control"
                        value="{{ route('orders.public', $order->no_pesanan) }}"
                        readonly>

                    <button class="btn btn-outline-primary"
                            type="button"
                            onclick="copyLink()">
                        <i class="bi bi-clipboard"></i>
                    </button>

                    <a href="{{ route('orders.public', $order->no_pesanan) }}"
                    target="_blank"
                    class="btn btn-primary">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>

            <span class="badge bg-primary fs-6">
                {{ $order->nama_status }}
            </span>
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
                            <td>{{ $item->nama_produk }}</td>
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
@endsection