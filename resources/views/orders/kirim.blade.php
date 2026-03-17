@extends('layouts.app')

@section('content')

<div class="container-fluid">

{{-- HEADER --}}
<div class="bg-white rounded-4 shadow-sm p-4 mb-4">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<div>
<h3 class="fw-bold mb-1">Kirim Pesanan</h3>

<div class="text-muted">
No Pesanan :
<span class="fw-semibold">
{{ $order->no_pesanan }}
</span>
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

<h5 class="fw-bold mb-3">
Informasi Pembeli
</h5>

<p>
<strong>Nama:</strong>
{{ $order->nama_pembeli }}
</p>

<p>
<strong>Telepon:</strong>
{{ $order->telepon ?? '-' }}
</p>

<p>
<strong>Alamat:</strong><br>
{{ $order->alamat }}
</p>

<p>
<strong>Metode Pembayaran:</strong>
{{ $order->metode_pembayaran ?? '-' }}
</p>

<p>
<strong>Jasa Kirim:</strong>
{{ $order->jasa_kirim ?? '-' }}
</p>

</div>
</div>

</div>


{{-- INFORMASI ORDER --}}
<div class="col-md-6">

<div class="card shadow-sm border-0 rounded-4 h-100">

<div class="card-body">

<h5 class="fw-bold mb-3">
Informasi Order
</h5>

<p>
<strong>Perusahaan:</strong>
{{ $order->company->nama ?? '-' }}
</p>

<p>
<strong>Divisi:</strong>
{{ $order->divisi->nama ?? '-' }}
</p>

<p>
<strong>Penjual:</strong>
{{ $order->nama_penjual }}
</p>

<p>
<strong>Tanggal:</strong>

{{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y H:i') }}

</p>

</div>
</div>

</div>

</div>


{{-- UPLOAD FOTO PENGIRIMAN --}}
<div class="card shadow-sm border-0 rounded-4 mt-4">

<div class="card-body">

<h5 class="fw-bold mb-3">
Upload Foto Pengiriman
</h5>

<form method="POST"
action="{{ url('/orders/'.$order->id.'/kirim') }}"
enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label class="form-label fw-semibold">
Foto Pengiriman
</label>

<input 
type="file"
name="foto_pengiriman"
accept="image/*"
capture="environment"
id="foto_pengiriman"
class="d-none"
required>

<button 
type="button"
class="btn btn-primary"
onclick="document.getElementById('foto_pengiriman').click()">

📷 Ambil Foto Pengiriman

</button>

<div class="mt-3">
<img id="previewFoto" 
class="img-fluid rounded shadow-sm"
style="display:none; max-height:300px;">
</div>

</div>

<button class="btn btn-primary">

<i class="bi bi-truck"></i>
Kirim Pesanan

</button>

<a href="{{ route('orders.index') }}"
class="btn btn-secondary">

← Kembali

</a>

</form>

</div>

</div>

</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto_pengiriman');
    const preview = document.getElementById('previewFoto');

    if(inputFoto){
        inputFoto.addEventListener('change', function(event){

            const file = event.target.files[0];

            if(file){

                const reader = new FileReader();

                reader.onload = function(e){
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(file);

            }

        });
    }

});
</script>