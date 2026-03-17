@php
function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
    $temp = "";

    if ($nilai < 12) {
        $temp = " " . $huruf[$nilai];
    } else if ($nilai < 20) {
        $temp = penyebut($nilai - 10) . " Belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai / 10) . " Puluh" . penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " Seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai / 100) . " Ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " Seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai / 1000) . " Ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai / 1000000) . " Juta" . penyebut($nilai % 1000000);
    }

    return $temp;
}

function terbilang($nilai) {
    return trim(penyebut($nilai)) . " Rupiah";
}
@endphp

@php
use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $order->no_pesanan }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        body{
            background:#f5f6fa;
        }

        .invoice-box{
            background:white;
            padding:40px;
            border-radius:10px;
        }

        .invoice-header{
            border-bottom:2px solid #eee;
            padding-bottom:20px;
            margin-bottom:25px;
        }

        .invoice-title{
            font-weight:700;
            font-size:28px;
        }

        .table th{
            background:#f8f9fa;
        }

        .total-box{
            background:#f8f9fa;
            padding:20px;
            border-radius:8px;
        }

        @media print{
            .btn-print{
                display:none;
            }

            body{
                background:white;
            }
        }

    </style>
</head>
<body>

<div class="container my-5">

    <div class="invoice-box shadow-sm">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center invoice-header">

            <div class="d-flex align-items-center gap-3">
                @if($company->logo)
                    <img src="{{ asset('storage/'.$company->logo) }}"
                        style="height:150px;width:auto;object-fit:contain;">
                @endif
                <div>
                    <h4 class="fw-bold mb-1">{{ $company->nama }}</h4>

                    @if($company->email)
                    <div class="text-muted small">
                        <i class="fa-solid fa-envelope me-1"></i>
                        {{ $company->email }}
                    </div>
                    @endif

                    @if($company->alamat)
                    <div class="text-muted small">
                        <i class="fa-solid fa-location-dot me-1"></i>
                        {{ $company->alamat }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="text-end">
                <div class="invoice-title">INVOICE</div>
                <small class="text-muted">
                    No: {{ $order->no_pesanan }}
                </small>
            </div>

        </div>

        <!-- BUTTON -->
        <div class="text-end mb-4">
            <button onclick="window.print()" class="btn btn-danger btn-sm btn-print">
                <i class="fa-solid fa-file-pdf"></i> Download PDF
            </button>
        </div>


        <!-- INFO -->
        <div class="row mb-4">

            <div class="col-md-6">

                <h6 class="fw-bold">Informasi Pembeli</h6>

                <p class="mb-1">
                    <strong>Nama:</strong> {{ $order->nama_pembeli }}
                </p>

                <p class="mb-1">
                    <strong>Telepon:</strong> {{ $order->telepon }}
                </p>

                <p class="mb-1">
                    <strong>Alamat:</strong> {{ $order->alamat }}
                </p>

                <p class="mb-1">
                    <strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }}
                </p>

                <p class="mb-1">
                    <strong>Jasa Kirim:</strong> {{ $order->jasa_kirim }}
                </p>

            </div>


            <div class="col-md-6 text-md-end">

                <h6 class="fw-bold">Detail Order</h6>

                <p class="mb-1">
                    <strong>Tanggal:</strong>
                    {{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y') }}
                </p>

                <p class="mb-1">
                    <strong>Status:</strong>
                    <span class="badge bg-success">
                        {{ $order->nama_status }}
                    </span>
                </p>

            </div>

            <hr class="mt-4 mb-3">
            
            @if($order->note)
                <div class="mt-4">
                    <strong>{{ $order->note->category_note }}</strong><br>
                    {{ $order->note->catatan }}
                </div>
            @endif

        </div>


        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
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

                        <td class="fw-semibold">
                            {{ $item->nama_produk }}
                            @if($item->catatan_produk)
                                <div class="text-muted small">
                                    <strong>Catatan Produk:</strong> {{ $item->catatan_produk }}
                                </div>
                            @endif
                        </td>

                        <td>
                            {{ $item->ukuran ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($item->harga,0,',','.') }}
                        </td>

                        <td>
                            {{ $item->qty }}
                        </td>

                        <td class="text-end fw-semibold">
                            Rp {{ number_format($item->subtotal,0,',','.') }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        <!-- TOTAL -->
        <div class="row justify-content-end mt-4">

            <div class="col-md-4">

                <div class="total-box">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>
                            Rp {{ number_format($order->sub_total,0,',','.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span>
                            Rp {{ number_format($order->sub_total,0,',','.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 p-3 border rounded">
            <em>{{ terbilang($order->sub_total) }}</em>
        </div>

        <div class="row mt-4">

    <div class="col-md-4 ms-auto me-5 text-end">
            <div>
                {{ $company->kota ?? 'Tangerang' }}, 
                {{ \Carbon\Carbon::now()->format('d M Y') }}
            </div>

            <div class="mt-1">
                Hormat Kami,
            </div>

            <div style="height:70px"></div>

            <div class="fw-semibold">
                {{ Auth::user()->name }}
            </div>

        </div>

    </div>


        <!-- FOOTER -->
        <div class="text-center text-muted mt-5">

            <p class="mb-1">
                -
            </p>

            <small>
                -
            </small>

        </div>


    </div>

</div>

</body>
</html>