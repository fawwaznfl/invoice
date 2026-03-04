@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Order Status</h4>

            <a href="{{ route('order-status.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('order-status.store') }}">
              @csrf

                <!-- Company -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Perusahaan</label>
                    <select name="company_id" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Progress Container -->
                <div id="progress-container">

                    <!-- Progress 1 (WAJIB) -->
                    <div class="progress-item mb-3">
                        <label class="form-label fw-semibold">
                            Progres Pertama
                        </label>
                        <input type="text"
                               name="progres_pertama"
                               class="form-control"
                               placeholder="Contoh: Pesanan Dibuat"
                               required>
                    </div>

                </div>

                <!-- Add Button -->
                <div class="mb-4">
                    <button type="button"
                            id="addProgress"
                            class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-plus-circle"></i> Tambah Progres
                    </button>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- SCRIPT -->
<script>
    let progressCount = 1;
    const maxProgress = 10;

    const progressNames = [
        '',
        'progres_pertama',
        'progres_kedua',
        'progres_ketiga',
        'progres_keempat',
        'progres_kelima',
        'progres_keenam',
        'progres_ketujuh',
        'progres_kedelapan',
        'progres_kesembilan',
        'progres_kesepuluh'
    ];

    document.getElementById('addProgress').addEventListener('click', function () {

        if (progressCount >= maxProgress) {
            alert('Maksimal 10 progres');
            return;
        }

        progressCount++;

        const container = document.getElementById('progress-container');

        const div = document.createElement('div');
        div.classList.add('progress-item', 'mb-3');

        div.innerHTML = `
            <label class="form-label fw-semibold">
                Progres ${progressCount}
            </label>
            <input type="text"
                   name="${progressNames[progressCount]}"
                   class="form-control"
                   placeholder="Masukkan nama progres">
        `;

        container.appendChild(div);
    });
</script>

@endsection