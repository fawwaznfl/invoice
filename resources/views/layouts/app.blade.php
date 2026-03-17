<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f9;
            overflow-x: hidden;
        }

        /* DESKTOP SIDEBAR */
        
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        /* MOBILE SIDEBAR */
        .mobile-sidebar {
            width: 75% !important;
            max-width: 280px;
            box-shadow: 5px 0 20px rgba(0,0,0,0.1);
        }

        /* NAVBAR STYLE */

        .navbar {
            height: 70px;
            border-radius: 12px;
            margin: 20px;
        }

        .search-box {
            background: #f5f5f9;
            padding: 8px 15px;
            border-radius: 10px;
            width: 350px;
        }

        .search-box input {
            background: transparent;
            font-size: 14px;
        }

        .navbar i {
            cursor: pointer;
            transition: 0.2s;
        }

        .navbar i:hover {
            color: #696cff;
        }
        .sidebar .nav-link {
            color: #697a8d;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 10px;
        }

        .sidebar .nav-link.active {
            background-color: #696cff;
            color: #fff;
        }

        .sidebar .nav-link:hover {
            background-color: #f1f1ff;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;
        }

        @media (max-width: 991px) {
            .content {
                padding: 20px;
            }
        }

        .card {
            border-radius: 16px !important;
        }

        .form-control {
            height: 45px;
            border-radius: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(105,108,255,0.15);
            border-color: #696cff;
        }

        .btn-primary {
            background-color: #696cff;
            border: none;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #5f61e6;
        }

        .form-select {
            height: 45px;
            border-radius: 10px;
        }

        .form-select {
            height: 45px;
            border-radius: 10px;
        }

        .btn-danger {
            border-radius: 12px;
            font-weight: 500;
        }

        .btn-danger:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>
<body>

<div class="d-flex">

    {{-- SIDEBAR DESKTOP --}}
    <div class="d-none d-lg-block">
        @include('components.sidebar')
    </div>

    {{-- SIDEBAR MOBILE --}}
    <div class="offcanvas offcanvas-start mobile-sidebar d-lg-none"
         tabindex="-1"
         id="mobileSidebar">
        <div class="offcanvas-body p-0">
            @include('components.sidebar')
        </div>
    </div>

    {{-- MAIN AREA --}}
    <div class="flex-fill">

        {{-- NAVBAR --}}
        <nav class="navbar navbar-expand-lg bg-white shadow-sm px-3 mx-3 mt-3 rounded-3">

            <div class="d-flex align-items-center flex-grow-1">

                {{-- HAMBURGER MOBILE --}}
                <button class="btn d-lg-none me-2"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>

                {{-- WELCOME TEXT --}}
                <div class="d-none d-lg-block">
                    <div class="fw-semibold">
                        Welcome, {{ auth()->user()->name }}
                    </div>
                    <small class="text-muted">
                        Have a productive day 
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <img src="{{ auth()->user()->photo_url }}"
                    class="rounded-circle navbar-avatar"
                    width="35"
                    height="35"
                    role="button"
                    data-bs-toggle="dropdown"
                    style="object-fit: cover;">
                </div>

            </div>
        </nav>

        {{-- CONTENT --}}
        <div class="content px-4">
            @yield('content')
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#0d6efd',
        timer: 2000,
        timerProgressBar: true
    });
</script>
@endif

{{-- Tombol Hapus --}}
<script>
document.addEventListener("click", function(e){

    if(e.target.closest(".btn-delete")){

        let form = e.target.closest("form");

        Swal.fire({
            title: "Yakin hapus data?",
            text: "Data tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let timeout = null;

    function loadData() {

        let searchInput = document.querySelector(".live-search");
        let filterSelect = document.querySelector(".live-filter");

        if(!searchInput) return;

        let url = searchInput.dataset.url;
        let search = searchInput.value;
        let company = filterSelect ? filterSelect.value : '';

        fetch(`${url}?search=${search}&company=${company}`, {
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById("table-data").innerHTML = data;
        });
    }

    document.addEventListener("keyup", function(e){
        if(e.target.classList.contains("live-search")){
            clearTimeout(timeout);
            timeout = setTimeout(loadData, 400);
        }
    });

    document.addEventListener("change", function(e){
        if(e.target.classList.contains("live-filter")){
            loadData();
        }
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#696cff',
        timer: 2000,
        timerProgressBar: true
    });
</script>
@endif

{{-- DELETE CONFIRM GLOBAL --}}
<script>
document.addEventListener("click", function(e){

    if(e.target.closest(".btn-delete")){

        let form = e.target.closest("form");

        Swal.fire({
            title: "Yakin hapus data?",
            text: "Data tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

});
</script>
@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const companySelect = document.getElementById('companySelect');
    const divisiSelect = document.getElementById('divisiSelect');

    companySelect.addEventListener('change', function() {
        const companyId = this.value;

        // reset divisi
        divisiSelect.innerHTML = '<option value="">Pilih Divisi</option>';

        if(companyId) {
            fetch(`/get-divisi/${companyId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(divisi => {
                    const option = document.createElement('option');
                    option.value = divisi.id;
                    option.text = divisi.nama;
                    divisiSelect.appendChild(option);
                });
            });
        }
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.querySelector(".live-search");
    const companySelect = document.querySelector(".live-filter");
    const tableBody = document.getElementById("table-data");

    let timeout = null;

    function fetchData() {
        const search = searchInput.value;
        const company_id = companySelect.value;

        fetch(`${searchInput.dataset.url}?search=${search}&company_id=${company_id}`, {
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(res => res.text())
        .then(html => {
            tableBody.innerHTML = html;
        });
    }

    searchInput.addEventListener("keyup", function() {
        clearTimeout(timeout);
        timeout = setTimeout(fetchData, 300);
    });

    companySelect.addEventListener("change", fetchData);
});
</script>

<script>
document.querySelectorAll('form.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault(); // hentikan submit default
        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data pegawai akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if(result.isConfirmed){
                form.submit(); // baru submit form jika user konfirmasi
            }
        });
    });
});
</script>

@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal Menyimpan!',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonColor: '#696cff'
    });
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal!',
        text: '{{ $errors->first() }}',
        confirmButtonColor: '#696cff'
    });
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        confirmButtonColor: '#696cff'
    });
</script>
@endif

<script>
function previewPhoto(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('previewImage').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<script>
function copyTracking(link) {
    navigator.clipboard.writeText(link)
        .then(() => {
            showToast("✔ Link berhasil disalin");
        });
}

function showToast(message) {
    const toast = document.createElement('div');
    toast.innerHTML = `
        <div class="toast align-items-center text-bg-success border-0 show position-fixed bottom-0 end-0 m-4">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 2000);
}
</script>

<script>

document.addEventListener("DOMContentLoaded", function(){

let searchInput = document.querySelector(".live-search");
let filter = document.querySelector(".live-filter");

function loadData(){

let url = searchInput.dataset.url;

let search = searchInput.value;
let company = filter ? filter.value : "";

fetch(`${url}?search=${search}&company_id=${company}`,{
headers:{
'X-Requested-With':'XMLHttpRequest'
}
})
.then(res => res.text())
.then(data => {
document.getElementById("table-data").innerHTML = data;
});

}

if(searchInput){
searchInput.addEventListener("keyup", loadData);
}

if(filter){
filter.addEventListener("change", loadData);
}

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function(){

let searchInput = document.querySelector(".live-search");
let filter = document.querySelector(".live-filter");

function loadData(){

let url = searchInput.dataset.url;

let search = searchInput.value;
let company = filter ? filter.value : "";

fetch(`${url}?search=${search}&company_id=${company}`,{
headers:{
'X-Requested-With':'XMLHttpRequest'
}
})
.then(res => res.text())
.then(data => {
document.getElementById("table-data").innerHTML = data;
});

}

if(searchInput){
searchInput.addEventListener("keyup", loadData);
}

if(filter){
filter.addEventListener("change", loadData);
}

});

</script>

<script>

document.querySelector('.live-search').addEventListener('keyup', function(){

    let keyword = this.value
    let url = this.dataset.url

    fetch(url + "?search=" + keyword,{
        headers:{
            "X-Requested-With":"XMLHttpRequest"
        }
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("table-data").innerHTML = data
    })

})

</script>

<script>

function confirmSelesai(){

    return Swal.fire({
        title: 'Selesaikan pekerjaan?',
        text: "Task ini akan diselesaikan",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Selesaikan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#28a745'
    }).then((result) => {

        if(result.isConfirmed){
            return true;
        }

        return false;

    });

}

</script>

<script>
document.getElementById('foto').onchange = function(evt){
    const [file] = this.files
    if(file){
        document.getElementById('preview').src = URL.createObjectURL(file)
    }
}
</script>

</body>
</html>