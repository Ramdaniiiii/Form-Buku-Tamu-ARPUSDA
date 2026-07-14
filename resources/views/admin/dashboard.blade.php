<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Kunjungan | Portal Admin</title>
    <!-- Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen">

    <div class="flex min-h-screen">
        
        <!-- Sidebar Modern Premium -->
        <aside class="w-72 bg-slate-950 text-slate-300 flex-shrink-0 border-r border-slate-800 flex flex-col justify-between">
            <div class="p-6">
                <!-- Portal Branding -->
                <div class="flex items-center space-x-3.5 mb-10">
                    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white w-10 h-10 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-blue-500/20">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <h2 class="text-white font-extrabold text-base leading-tight">Admin ARPUSDA</h2>
                        <span class="text-[9px] text-blue-400 font-extrabold tracking-widest uppercase">KONSOL ANALISIS</span>
                    </div>
                </div>

                <!-- Navigasi -->
                <nav class="space-y-1.5">
                    <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase px-4 mb-3">Menu Laporan</p>
                    <a href="/admin/dashboard" class="flex items-center space-x-3.5 py-3 px-4 rounded-xl bg-blue-600 text-white font-semibold shadow-md shadow-blue-700/10 transition">
                        <i class="fa-solid fa-table-columns text-sm"></i>
                        <span class="text-sm">Analisis Dashboard</span>
                    </a>
                    <a href="{{ url('/') }}" target="_blank" class="flex items-center space-x-3.5 py-3 px-4 rounded-xl hover:bg-slate-900 text-slate-400 hover:text-slate-200 transition">
                        <i class="fa-solid fa-display text-sm"></i>
                        <span class="text-sm">Buka Buku Tamu</span>
                    </a>
                </nav>
            </div>

            <!-- Identitas User (Footer Sidebar) -->
            <div class="p-6 border-t border-slate-900 bg-slate-950 flex items-center space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center font-bold text-white text-sm shadow-inner">
                    AD
                </div>
                <div>
                    <p class="text-xs font-bold text-white">Administrator</p>
                    <p class="text-[10px] text-slate-500 font-medium">Pengelola Data Internal</p>
                </div>
            </div>
        </aside>

        <!-- Workspace Utama -->
        <main class="flex-1 p-10 overflow-y-auto">
            
            <!-- Dashboard Header -->
            <header class="flex flex-col md:flex-row md:items-center justify-between pb-8 mb-10 border-b border-slate-200/80 gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-950 tracking-tight">Analisis Grafik Pengunjung</h1>
                    <p class="text-sm text-slate-500 mt-1">Pantau tren dan perilaku kehadiran pengunjung secara dinamis.</p>
                </div>
                <div class="flex items-center">
                    <span class="text-xs bg-white border border-slate-200 text-slate-700 px-4 py-2.5 rounded-xl font-bold shadow-sm flex items-center gap-2">
                        <i class="fa-regular fa-calendar-days text-blue-600"></i> {{ date('d M Y') }}
                    </span>
                </div>
            </header>

            <!-- Cards Indikator Kinerja Utama (KPI Cards) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                
                <!-- Card 1: Hari ini -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="absolute right-0 bottom-0 text-slate-100 translate-y-6 translate-x-3 scale-110">
                        <i class="fa-solid fa-user-group text-8xl opacity-15"></i>
                    </div>
                    <div class="relative z-10">
                        <span class="text-[10px] font-extrabold text-blue-600 tracking-wider uppercase">Pengunjung Hari Ini</span>
                        <p class="text-3xl font-extrabold text-slate-900 mt-2.5">{{ $today }} <span class="text-sm font-semibold text-slate-400">Orang</span></p>
                        <p class="text-[11px] text-slate-400 mt-3"><i class="fa-solid fa-arrows-rotate mr-1"></i> Sinkronisasi *realtime*</p>
                    </div>
                    <div class="bg-blue-50 text-blue-600 w-12 h-12 rounded-xl flex items-center justify-center relative z-10 shadow-xs">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                </div>

                <!-- Card 2: Bulan ini -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="absolute right-0 bottom-0 text-slate-100 translate-y-6 translate-x-3 scale-110">
                        <i class="fa-solid fa-calendar-check text-8xl opacity-15"></i>
                    </div>
                    <div class="relative z-10">
                        <span class="text-[10px] font-extrabold text-emerald-600 tracking-wider uppercase">Total Bulan Ini</span>
                        <p class="text-3xl font-extrabold text-slate-900 mt-2.5">{{ $thisMonth }} <span class="text-sm font-semibold text-slate-400">Orang</span></p>
                        <p class="text-[11px] text-slate-400 mt-3"><i class="fa-solid fa-chart-line mr-1"></i> Akumulasi bulan berjalan</p>
                    </div>
                    <div class="bg-emerald-50 text-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center relative z-10 shadow-xs">
                        <i class="fa-solid fa-chart-bar text-lg"></i>
                    </div>
                </div>

                <!-- Card 3: Keperluan Terbanyak -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="absolute right-0 bottom-0 text-slate-100 translate-y-6 translate-x-3 scale-110">
                        <i class="fa-solid fa-medal text-8xl opacity-15"></i>
                    </div>
                    <div class="relative z-10 max-w-[70%]">
                        <span class="text-[10px] font-extrabold text-amber-600 tracking-wider uppercase">Tujuan Dominan</span>
                        <p class="text-base font-extrabold text-slate-900 mt-2.5 truncate">{{ $topPurpose }}</p>
                        <p class="text-[11px] text-slate-400 mt-3"><i class="fa-solid fa-star mr-1"></i> Berdasarkan statistik tertinggi</p>
                    </div>
                    <div class="bg-amber-50 text-amber-600 w-12 h-12 rounded-xl flex items-center justify-center relative z-10 shadow-xs">
                        <i class="fa-solid fa-medal text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Panel Grafik Integrasi -->
            <div class="bg-white p-8 rounded-3xl border border-slate-200/60 shadow-sm max-w-5xl">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Kurva Grafik Kunjungan (7 Hari Terakhir)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Representasi jumlah pengunjung harian.</p>
                    </div>
                </div>
                <div class="relative w-full h-88">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

        </main>
    </div>

    <!-- Chart JS Integrasi dengan Efek Gradient Garis -->
    <script>
        const ctx = document.getElementById('visitorChart').getContext('2d');
        
        // Membuat gradasi warna biru di bawah garis grafik
        const blueGradient = ctx.createLinearGradient(0, 0, 0, 320);
        blueGradient.addColorStop(0, 'rgba(29, 78, 216, 0.35)');
        blueGradient.addColorStop(1, 'rgba(29, 78, 216, 0.0)');

        const visitorChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: {!! json_encode($days) !!},
                datasets: [{
                    label: 'Pengunjung',
                    data: {!! json_encode($counts) !!},
                    fill: true,
                    backgroundColor: blueGradient,
                    borderColor: 'rgb(29, 78, 216)',
                    borderWidth: 3,
                    tension: 0.38,
                    pointBackgroundColor: 'rgb(29, 78, 216)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 8,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11,
                                weight: '500'
                            },
                            color: '#64748b'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 11,
                                weight: '500'
                            },
                            color: '#64748b'
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>