<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $order->no_pesanan }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">INVOICE</h2>
        <button onclick="window.print()" class="btn btn-dark btn-sm">
            Print
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <h5>Informasi Pembeli</h5>
            <p>
                <strong>Nama:</strong> {{ $order->nama_pembeli }} <br>
                <strong>Telepon:</strong> {{ $order->telepon }} <br>
                <strong>Alamat:</strong> {{ $order->alamat }} <br>
                <strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }} <br>
                <strong>Jasa Kirim:</strong> {{ $order->jasa_kirim }} <br>
            </p>
        </div>

        <div class="col-md-6 text-md-end">
            <h5>Informasi Order</h5>
            <p>
                <strong>No Pesanan:</strong> {{ $order->no_pesanan }} <br>
                <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y') }} <br>
                <strong>Status:</strong> {{ $order->nama_status }}
            </p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->ukuran ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td class="text-end">
                            Rp {{ number_format($item->subtotal,0,',','.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end">
                            Rp {{ number_format($order->sub_total,0,',','.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="mt-5 text-center text-muted">
        Terima kasih telah berbelanja 🙏
    </div>

</div>

</body>
</html>