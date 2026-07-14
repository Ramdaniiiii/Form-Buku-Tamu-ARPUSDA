<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buku Tamu Digital | Dinas Arsip dan Perpustakaan Kabupaten Banyumas</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

        *{
            font-family:'Plus Jakarta Sans',sans-serif;
        }

        body{

            background:#f5f7fb;

        }

        .hero-bg{

    background:linear-gradient(
        135deg,
        #17233d 0%,
        #1b2f56 50%,
        #203b6b 100%
    );

}

        .glass{

            backdrop-filter:blur(15px);

            background:rgba(255,255,255,.08);

        }

        .card{

            background:white;

            border-radius:24px;

            box-shadow:0 15px 35px rgba(0,0,0,.08);

        }

    </style>

</head>

<body>

<header class="fixed top-4 left-0 right-0 z-50">

    <div class="max-w-7xl mx-auto px-4">

        <div class="bg-white rounded-3xl shadow-lg">

            <div class="flex items-center justify-between px-8 py-4">

                <!-- Logo -->
                <div class="flex items-center gap-4">

                    <img
                        src="{{ asset('images/logo-banyumas.png') }}"
                        alt="Logo Banyumas"
                        class="w-12 h-12 object-contain">

                    <div>

                        <h1 class="text-[17px] font-bold leading-tight text-slate-900">

                            Dinas Arsip dan Perpustakaan Daerah
                            <br>
                            Kabupaten Banyumas

                        </h1>

                        <p class="text-xs text-slate-500 mt-1">

                            Pemerintah Kabupaten Banyumas

                        </p>

                    </div>

                </div>

                <!-- Tombol -->
                <a href="/admin/dashboard"
                   class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">

                    Dashboard Admin

                </a>

            </div>

        </div>

    </div>

</header>

<section class="hero-bg pt-40">

<div class="max-w-7xl mx-auto">

<div class="grid lg:grid-cols-2 gap-12 px-8 py-16 items-center">

<div>

<div class="inline-flex items-center bg-blue-100 text-blue-900 px-4 py-2 rounded-full font-semibold mb-6">

<i class="fa-solid fa-book mr-2"></i>

BUKU TAMU DIGITAL

</div>

<h2 class="text-5xl font-extrabold text-white leading-tight">

Selamat Datang

di

Dinas Arsip dan

Perpustakaan

Kabupaten Banyumas

</h2>

<p class="text-blue-100 mt-8 text-lg leading-8">

Silakan mengisi buku tamu digital sebagai bukti kunjungan.

Data yang Anda isi akan digunakan sebagai bahan analisis statistik pelayanan.

</p>

<div class="grid grid-cols-2 gap-5 mt-10">

<div class="glass rounded-2xl p-5 text-white">

<i class="fa-solid fa-clock text-3xl mb-4"></i>

<h4 class="font-bold">

Jam Pelayanan

</h4>

<p class="text-sm mt-2">

Senin - Jumat

07.30 - 14.30 WIB

</p>

</div>

<div class="glass rounded-2xl p-5 text-white">

<i class="fa-solid fa-location-dot text-3xl mb-4"></i>

<h4 class="font-bold">

Lokasi

</h4>

<p class="text-sm mt-2">

Jl. Jend. Gatot Subroto No. 85

Purwokerto

</p>

</div>

</div>

</div>

<div>

<div class="card p-8">

<div class="flex items-center mb-6">

<div class="w-14 h-14 rounded-2xl bg-blue-700 text-white flex items-center justify-center">

<i class="fa-solid fa-user-pen text-xl"></i>

</div>

<div class="ml-4">

<h3 class="text-2xl font-bold">

Form Buku Tamu

</h3>

<p class="text-gray-500">

Silakan isi data dengan benar

</p>

</div>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl mb-6">

{{ session('success') }}

</div>

@endif

<form action="{{ url('/visitor/store') }}" method="POST">

@csrf
{{-- =========================
    FORM INPUT
========================= --}}

<div class="space-y-6">

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Nama Lengkap
        </label>

        <div class="relative">

            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                <i class="fa-regular fa-user"></i>
            </span>

            <input
                type="text"
                name="name"
                required
                placeholder="Masukkan nama lengkap"

                class="w-full pl-12 pr-4 py-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition">

        </div>

        @error('name')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>



    {{-- Instansi --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-2">

            Asal Instansi / Sekolah

        </label>

        <div class="relative">

            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">

                <i class="fa-solid fa-building"></i>

            </span>

            <input

                type="text"

                name="institution"

                required

                placeholder="Contoh : Universitas Jenderal Soedirman"

                class="w-full pl-12 pr-4 py-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition">

        </div>

        @error('institution')

            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>

        @enderror

    </div>



    {{-- Tujuan --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-2">

            Tujuan Kunjungan

        </label>

        <div class="relative">

            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">

                <i class="fa-solid fa-clipboard-list"></i>

            </span>

            <select

                name="purpose"

                required

                class="appearance-none w-full pl-12 pr-10 py-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition bg-white">

                <option value="">-- Pilih Tujuan --</option>

                <option value="Membaca Buku">📚 Membaca Buku</option>

                <option value="Meminjam / Mengembalikan Buku">📖 Meminjam / Mengembalikan Buku</option>

                <option value="Akses Ruang Arsip">🗂️ Akses Ruang Arsip</option>

                <option value="Studi Banding / Penelitian">🎓 Studi Banding / Penelitian</option>

            </select>

            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">

                <i class="fa-solid fa-chevron-down"></i>

            </span>

        </div>

        @error('purpose')

            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>

        @enderror

    </div>



    {{-- Tombol --}}
    <button

        type="submit"

        class="w-full py-4 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-lg transition duration-300 shadow-lg hover:shadow-xl">

        <i class="fa-solid fa-paper-plane mr-2"></i>

        Simpan Kehadiran

    </button>

</div>

</form>

</div>

{{-- Card Jam Pelayanan --}}

<div class="mt-8 bg-white rounded-3xl shadow-xl p-8">

    <div class="flex items-center mb-6">

        <div class="w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center">

            <i class="fa-solid fa-clock"></i>

        </div>

        <div class="ml-4">

            <h3 class="text-xl font-bold">

                Jam Pelayanan

            </h3>

            <p class="text-gray-500">

                Hari Operasional

            </p>

        </div>

    </div>

    <div class="space-y-5 text-slate-700">

    <div class="flex justify-between border-b pb-4">

        <span class="font-semibold">
            Senin - Jumat
        </span>

        <span class="font-bold text-blue-700">
            07.30 - 14.30
        </span>

    </div>

    <div class="flex justify-between">

        <span class="font-semibold">
            Sabtu - Minggu
        </span>

        <span class="font-bold text-red-600">
            Tutup
        </span>

    </div>

</div>



        </div>

    </div>

</div>

</div>

</div>

</div>

</section>
<!-- ===========================
     INFORMASI DINAS
============================ -->

<section class="py-20 bg-slate-50">

    <div class="max-w-7xl mx-auto px-8">

        <div class="text-center mb-14">

            <h2 class="text-4xl font-extrabold text-slate-800">

                Informasi Dinas

            </h2>

            <p class="text-slate-500 mt-3">

                Dinas Arsip dan Perpustakaan Daerah Kabupaten Banyumas

            </p>

        </div>

        <div class="grid lg:grid-cols-2 gap-10">

            <!-- Card Informasi -->

            <div class="bg-white rounded-3xl shadow-xl p-10">

                <div class="flex items-center mb-8">

                    <div class="w-16 h-16 rounded-2xl bg-blue-700 text-white flex items-center justify-center">

                        <i class="fa-solid fa-building-columns text-2xl"></i>

                    </div>

                    <div class="ml-5">

                        <h3 class="text-2xl font-bold">

                            Profil Singkat

                        </h3>

                        <p class="text-gray-500">

                            Pemerintah Kabupaten Banyumas

                        </p>

                    </div>

                </div>

                <p class="text-gray-600 leading-8">

                    Dinas Arsip dan Perpustakaan Daerah Kabupaten Banyumas
                    merupakan instansi pemerintah daerah yang bertugas
                    menyelenggarakan pelayanan perpustakaan,
                    pengelolaan arsip daerah,
                    pelestarian dokumen,
                    serta peningkatan budaya literasi masyarakat.

                </p>

                <div class="mt-10 space-y-6">

                    <div class="flex items-start">

                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">

                            <i class="fa-solid fa-location-dot"></i>

                        </div>

                        <div class="ml-4">

                            <h4 class="font-bold">

                                Alamat

                            </h4>

                            <p class="text-gray-600">

                                Jl. Jend. Gatot Subroto No. 85
                                <br>
                                Purwokerto

                            </p>

                        </div>

                    </div>

                    <div class="flex items-start">

                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">

                            <i class="fa-solid fa-phone"></i>

                        </div>

                        <div class="ml-4">

                            <h4 class="font-bold">

                                Telepon

                            </h4>

                            <p class="text-gray-600">

                                (0281) 636115
                                <br>
                                (0281) 635967

                            </p>

                        </div>

                    </div>

                    <div class="flex items-start">

                        <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">

                            <i class="fa-solid fa-envelope"></i>

                        </div>

                        <div class="ml-4">

                            <h4 class="font-bold">

                                Email

                            </h4>

                            <p class="text-gray-600">

                                arpusda@banyumaskab.go.id

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Google Maps -->

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                <div class="bg-blue-700 text-white p-6">

                    <h3 class="text-2xl font-bold">

                        Lokasi Kantor

                    </h3>

                    <p class="text-blue-100 mt-2">

                        Google Maps

                    </p>

                </div>

                <iframe

                    src="https://maps.google.com/maps?q=Dinas%20Arsip%20dan%20Perpustakaan%20Kabupaten%20Banyumas&t=&z=15&ie=UTF8&iwloc=&output=embed"

                    width="100%"

                    height="470"

                    style="border:0;"

                    loading="lazy"

                    allowfullscreen>

                </iframe>

            </div>

        </div>

    </div>

</section>


<!-- ===========================
        FOOTER
============================ -->

<footer class="bg-slate-900 text-white">

    <div class="max-w-7xl mx-auto px-8 py-14">

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- Logo -->

            <div>

                <div class="flex items-center gap-4">

                    <img src="{{ asset('images/logo-banyumas.png') }}"
                        class="w-16 h-16 object-contain">

                    <div>

                        <h3 class="font-bold text-xl">

                            Dinas Arsip dan Perpustakaan

                        </h3>

                        <p class="text-slate-400 text-sm">

                            Kabupaten Banyumas

                        </p>

                    </div>

                </div>

                <p class="mt-6 text-slate-400 leading-8">

                    Sistem Buku Tamu Digital ini dibuat
                    untuk mempermudah pencatatan pengunjung
                    sekaligus membantu analisis statistik
                    pelayanan secara real-time.

                </p>

            </div>

            <!-- Menu -->

            <div>

                <h3 class="font-bold text-xl mb-6">

                    Menu

                </h3>

                <ul class="space-y-4">

                    <li>

                        <a href="/"
                        class="hover:text-blue-400 transition">

                            Beranda

                        </a>

                    </li>

                    <li>

                        <a href="/admin/dashboard"
                        class="hover:text-blue-400 transition">

                            Dashboard

                        </a>

                    </li>

                    <li>

                        <a href="#"
                        class="hover:text-blue-400 transition">

                            Tentang Kami

                        </a>

                    </li>

                    <li>

                        <a href="#"
                        class="hover:text-blue-400 transition">

                            Hubungi Kami

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Kontak -->

            <div>

                <h3 class="font-bold text-xl mb-6">

                    Hubungi Kami

                </h3>

                <div class="space-y-5">

                    <div class="flex items-start">

                        <i class="fa-solid fa-location-dot mt-1 text-blue-400"></i>

                        <span class="ml-4 text-slate-300">

                            Jl. Jend. Gatot Subroto No. 85
                            <br>
                            Purwokerto

                        </span>

                    </div>

                    <div class="flex items-start">

                        <i class="fa-solid fa-phone mt-1 text-green-400"></i>

                        <span class="ml-4 text-slate-300">

                            (0281) 636115
                            <br>
                            (0281) 635967

                        </span>

                    </div>

                    <div class="flex items-start">

                        <i class="fa-solid fa-envelope mt-1 text-red-400"></i>

                        <span class="ml-4 text-slate-300">

                            arpusda@banyumaskab.go.id

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Copyright -->

    <div class="max-w-7xl mx-auto py-8 text-center">

    <p class="text-slate-300 text-sm font-medium">

        © 2026 Dinas Arsip dan Perpustakaan Daerah Kabupaten Banyumas

    </p>

    <p class="text-slate-500 text-sm mt-2">

        Pemerintah Kabupaten Banyumas

    </p>

    <p class="text-slate-500 text-sm">

        

    </p>

</div>

        </div>

    </div>

</footer>

<!-- Tombol Scroll Atas -->

<button
id="scrollTop"

class="fixed bottom-8 right-8 w-14 h-14 rounded-full bg-blue-700 hover:bg-blue-800 text-white shadow-xl hidden transition">

<i class="fa-solid fa-arrow-up"></i>

</button>

<script>

const btn=document.getElementById('scrollTop');

window.addEventListener('scroll',()=>{

if(window.scrollY>300){

btn.classList.remove('hidden');

}else{

btn.classList.add('hidden');

}

});

btn.onclick=()=>{

window.scrollTo({

top:0,

behavior:'smooth'

});

};

</script>

</body>
</html>