@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambahkan Order</h4>

            <a href="{{ route('orders.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi Kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body p-4">

            <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- COMPANY --}}
                <div class="mb-3">
                    <label class="fw-semibold">Perusahaan</label>
                    <select name="company_id" id="company" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- AUTO NO PESANAN --}}
                <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="no_pesanan" class="fw-semibold mb-0">
                        No Pesanan
                    </label>

                    <button type="button"
                            id="generateNo"
                            class="btn btn-sm btn-success px-3">
                        Isi Otomatis
                    </button>
                </div>

                <input type="text"
                    name="no_pesanan"
                    id="no_pesanan"
                    class="form-control"
                    placeholder="Masukkan No Pesanan"
                    required>
            </div>

                {{-- STATUS DINAMIS --}}
                <div class="mb-4">
                    <label class="fw-semibold">Status</label>
                    <select name="nama_status" id="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                    </select>
                </div>

                {{-- NOTE --}}
                <div class="mb-4">
                    <label class="fw-semibold">Note</label>
                    <select name="note_id" id="note" class="form-select">
                        <option value="">-- Pilih Note --</option>
                    </select>
                </div>

                {{-- DATA PEMBELI --}}
                <h5 class="fw-bold mb-3">Data Pembeli</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="fw-semibold">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli"
                            class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-semibold">Nama Penjual</label>
                        <input type="text" name="nama_penjual"
                            class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-semibold">Telepon</label>
                        <input type="text" name="telepon"
                            class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="fw-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metodePembayaran" class="form-select">
                            <option value="">-- Pilih Metode --</option>
                            <option value="qris">QRIS</option>
                            <option value="tf">Transfer</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="buktiTransferField" style="display:none;">
                        <label class="fw-semibold">Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" class="form-control">
                        <small class="text-muted">Upload jika pembayaran via QRIS atau Transfer</small>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-semibold">Jasa Kirim</label>
                        <select name="jasa_kirim" id="jasa_kirim" class="form-select">
                            <option value="">-- Pilih Jasa Kirim --</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-semibold">Diserahkan oleh Divisi</label>
                        <select name="divisi_id" id="divisi" class="form-select" required>
                            <option value="">-- Pilih Divisi --</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="fw-semibold">Alamat</label>
                        <textarea name="alamat"
                                class="form-control"
                                rows="2"
                                required></textarea>
                    </div>
                </div>

                <hr>                

                {{-- MULTI PRODUCT --}}
                <h5 class="fw-bold mb-3">Produk</h5>

                <div id="product-container"></div>

                <button type="button" id="addProduct"
                        class="btn btn-outline-primary rounded-pill mb-4">
                    + Tambah Produk
                </button>

                <div class="text-end">
                    <h5>Total: Rp <span id="grandTotal">0</span></h5>
                    <input type="hidden" name="sub_total" id="final_total">
                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-primary px-4">
                        Simpan Order
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function() {

    document.querySelectorAll('.harga').forEach(input => {
        let cleanValue = input.value.replace(/\D/g, '');
        input.value = cleanValue;
    });

});

let productIndex = 0;

function generateNoPesanan() {
    const random = Math.floor(1000 + Math.random() * 9000);
    const date = new Date().toISOString().slice(0,10).replace(/-/g,"");

    return "ORD-" + date + "-" + random;
}

document.getElementById('generateNo').addEventListener('click', function() {
    document.getElementById('no_pesanan').value = generateNoPesanan();
});

document.getElementById('company').addEventListener('change', function() {
    fetch('/get-status/' + this.value)
    .then(res => res.json())
    .then(data => {
        let statusSelect = document.getElementById('status');
        statusSelect.innerHTML = '<option value="">-- Pilih Status --</option>';

        data.forEach(status => {
            statusSelect.innerHTML += `<option value="${status}">${status}</option>`;
        });
    });
});

document.getElementById('company').addEventListener('change', function() {

    let companyId = this.value;

    // STATUS
    fetch('/get-status/' + companyId)
    .then(res => res.json())
    .then(data => {
        let statusSelect = document.getElementById('status');
        statusSelect.innerHTML = '<option value="">-- Pilih Status --</option>';

        data.forEach(status => {
            statusSelect.innerHTML += `<option value="${status}">${status}</option>`;
        });
    });

    // DIVISI
    fetch('/get-divisi/' + companyId)
    .then(res => res.json())
    .then(data => {
        let divisiSelect = document.getElementById('divisi');
        divisiSelect.innerHTML = '<option value="">-- Pilih Divisi --</option>';

        data.forEach(divisi => {
            divisiSelect.innerHTML += `<option value="${divisi.id}">${divisi.nama}</option>`;
        });
    });

    // JASA KIRIM
    fetch('/get-jasa-kirim/' + companyId)
    .then(res => res.json())
    .then(data => {
        let jasaSelect = document.getElementById('jasa_kirim');
        jasaSelect.innerHTML = '<option value="">-- Pilih Jasa Kirim --</option>';

        data.forEach(jasa => {
            jasaSelect.innerHTML += `<option value="${jasa.nama_jasa_kirim}">${jasa.nama_jasa_kirim}</option>`;
        });
    });

    // NOTES
    fetch('/get-notes/' + companyId)
    .then(res => res.json())
    .then(data => {
        let noteSelect = document.getElementById('note');
        noteSelect.innerHTML = '<option value="">-- Pilih Note --</option>';

        data.forEach(note => {
            noteSelect.innerHTML += `<option value="${note.id}">
                ${note.category_note}
            </option>`;
        });
    });

});

document.getElementById('addProduct').addEventListener('click', function() {

    productIndex++;

    let html = `
    <div class="card p-3 mb-3 border product-item">
        <div class="row g-3">

            <div class="col-md-4">
                <input type="text" 
                    name="products[${productIndex}][nama_produk]" 
                    class="form-control mb-2" 
                    placeholder="Nama Produk" required>

                <input type="text" 
                    name="products[${productIndex}][catatan_produk]" 
                    class="form-control" 
                    placeholder="Catatan Produk (optional)">
            </div>

            <div class="col-md-2">
                <input type="text" name="products[${productIndex}][ukuran]" 
                       class="form-control" placeholder="Ukuran">
            </div>

            <div class="col-md-2">
                <input type="text"
                    name="products[${productIndex}][harga]" 
                    class="form-control harga" 
                    placeholder="Harga" required>
            </div>

            <div class="col-md-2">
                <input type="number" name="products[${productIndex}][qty]" 
                       class="form-control qty" placeholder="Qty" required>
            </div>

            <div class="col-md-2">
                <input type="text" class="form-control subtotal bg-light" 
                       placeholder="Subtotal" readonly>
            </div>

        </div>
    </div>
    `;

    document.getElementById('product-container').insertAdjacentHTML('beforeend', html);
});

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('harga')) {

        let angka = e.target.value.replace(/\D/g, '');
        e.target.value = formatRupiah(angka);

    }

    if (e.target.classList.contains('harga') || 
        e.target.classList.contains('qty')) {

        let card = e.target.closest('.product-item');

        let hargaRaw = card.querySelector('.harga').value.replace(/\D/g, '');
        let harga = parseInt(hargaRaw) || 0;
        let qty = parseInt(card.querySelector('.qty').value) || 0;

        let subtotal = harga * qty;

        card.querySelector('.subtotal').value = formatRupiah(subtotal);

        updateGrandTotal();
    }
});

function updateGrandTotal() {
    let total = 0;

    document.querySelectorAll('.product-item').forEach(card => {

        let hargaRaw = card.querySelector('.harga').value.replace(/\D/g, '');
        let harga = parseInt(hargaRaw) || 0;
        let qty = parseInt(card.querySelector('.qty').value) || 0;

        total += harga * qty;
    });

    document.getElementById('grandTotal').innerText = formatRupiah(total);
    document.getElementById('final_total').value = total; 
}

function formatRupiah(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}

const metode = document.getElementById('metodePembayaran');
const buktiField = document.getElementById('buktiTransferField');

metode.addEventListener('change', function() {

    if (this.value === 'tf' || this.value === 'qris') {
        buktiField.style.display = 'block';
    } else {
        buktiField.style.display = 'none';
    }

});

</script>


@endsection