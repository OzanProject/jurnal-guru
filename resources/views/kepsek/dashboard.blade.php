@extends('layouts.kepsek')

@section('title', 'Monitoring Jurnal')

@section('content')

    @if($announcements && $announcements->count() > 0)
    <div class="mb-8 space-y-4">
        @foreach($announcements as $announcement)
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 p-5 rounded-2xl shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 text-amber-500/20 text-6xl -mt-2 -mr-2"><i class="fa-solid fa-bullhorn"></i></div>
            <div class="relative z-10">
            <h4 class="font-black text-amber-800 text-lg mb-1 flex items-center">
                <i class="fa-solid fa-bell text-amber-600 mr-2 animate-bounce"></i> {{ $announcement->title }}
            </h4>
            <div class="text-amber-700 text-sm whitespace-pre-wrap">{{ $announcement->content }}</div>
            <p class="text-xs text-amber-600/70 mt-3 font-bold uppercase tracking-widest">{{ $announcement->created_at->diffForHumans() }} • PENGUMUMAN ADMIN</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Monitoring</h1>
            <p class="text-gray-500 mt-1"><i class="fa-regular fa-calendar text-indigo-500 mr-1"></i> {{ $hariIni }}</p>
        </div>

        <form id="exportForm" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-2">
                <select name="month" class="text-sm border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 py-2 pl-3 pr-8">
                    <option value="">Semua Bulan</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ date('m') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
                <select name="year" class="text-sm border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 py-2 pl-3 pr-8">
                    @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                        <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="h-8 w-px bg-gray-100 mx-1"></div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="submitExport('{{ route('kepsek.export.excel') }}')"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-md shadow-emerald-100 transition duration-200 flex items-center">
                    <i class="fa-solid fa-file-excel mr-2"></i> EXCEL
                </button>
                <button type="button" onclick="submitExport('{{ route('kepsek.export.pdf') }}')"
                    class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-md shadow-rose-100 transition duration-200 flex items-center">
                    <i class="fa-solid fa-file-pdf mr-2"></i> PDF PREMIUM
                </button>
            </div>
        </form>
    </div>

    <script>
        function submitExport(url) {
            const form = document.getElementById('exportForm');
            form.action = url;
            form.submit();
        }
    </script>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex items-center">
            <div class="bg-indigo-100 text-indigo-600 rounded-lg h-12 w-12 flex items-center justify-center text-2xl mr-4">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Guru Aktif</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $totalGuru }} <span
                        class="text-sm font-normal text-gray-500">Orang</span></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex items-center">
            <div class="bg-green-100 text-green-600 rounded-lg h-12 w-12 flex items-center justify-center text-2xl mr-4">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Jurnal Masuk Hari Ini</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $jurnalHariIni }} <span
                        class="text-sm font-normal text-gray-500">Laporan</span></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex items-center">
            <div class="bg-orange-100 text-orange-600 rounded-lg h-12 w-12 flex items-center justify-center text-2xl mr-4">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Tingkat Kepatuhan</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $complianceRate }}<span class="text-sm font-normal text-gray-500">%</span>
                </h3>
            </div>
        </div>
    </div>

    <!-- Visual Monitoring Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Attendance Trend Chart -->
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Tren Ketidakhadiran Siswa</h3>
                    <p class="text-lg font-bold text-gray-800 mt-1">Sakit, Izin & Alpha (14 Hari)</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-500">
                    <i class="fa-solid fa-chart-line text-xl"></i>
                </div>
            </div>
            <div class="h-[300px]">
                <canvas id="attendanceTrendChart"></canvas>
            </div>
        </div>

        <!-- Journal Status Summary -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 text-center">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Status Jurnal</h3>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500">
                    <i class="fa-solid fa-file-invoice text-lg"></i>
                </div>
            </div>
            <div class="h-[200px] flex items-center justify-center relative">
                <canvas id="kepsekJournalChart"></canvas>
            </div>
            <div class="mt-6 pt-6 border-t border-gray-50 flex justify-center gap-6">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">Reviewed</p>
                    <p class="font-bold text-indigo-600">{{ $journalStatus['reviewed'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">Submitted</p>
                    <p class="font-bold text-emerald-600">{{ $journalStatus['submitted'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">Draft</p>
                    <p class="font-bold text-amber-600">{{ $journalStatus['draft'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Visual Monitoring Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Teacher Performance Bar -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Guru Teraktif</h3>
                    <p class="text-lg font-bold text-gray-800 mt-1">Top 5 Performa Bulan Ini</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500">
                    <i class="fa-solid fa-trophy text-lg"></i>
                </div>
            </div>
            <div class="h-[250px]">
                <canvas id="teacherPerformanceChart"></canvas>
            </div>
        </div>

        <!-- System Quick Info -->
        <div class="bg-indigo-600 p-8 rounded-2xl shadow-xl text-white relative overflow-hidden group">
            <div class="relative z-10">
                <h3 class="text-xs font-black text-indigo-200 uppercase tracking-[0.2em] mb-4">Informasi Sistem</h3>
                <h2 class="text-2xl font-bold mb-6">Monitoring Jurnal Guru Digital</h2>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 bg-white/10 p-4 rounded-xl backdrop-blur-sm border border-white/10">
                        <i class="fa-solid fa-circle-info text-indigo-200"></i>
                        <p class="text-sm">Data statistik diperbarui secara real-time setiap kali guru melakukan pengiriman jurnal.</p>
                    </div>
                    <div class="flex items-center gap-4 bg-white/10 p-4 rounded-xl backdrop-blur-sm border border-white/10">
                        <i class="fa-solid fa-lightbulb text-amber-300"></i>
                        <p class="text-sm shadow-sm">Gunakan tombol ekspor di atas untuk mengunduh laporan bulanan format PDF atau Excel.</p>
                    </div>
                </div>
            </div>
            <i class="fa-solid fa-chart-pie absolute -bottom-10 -right-10 text-[180px] text-indigo-500/30 group-hover:scale-110 transition-transform duration-700"></i>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartConfig = {
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { borderDash: [5, 5], color: '#f1f5f9' }, 
                    ticks: { font: { weight: '600', size: 10, family: 'Inter' } } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { font: { weight: '600', size: 10, family: 'Inter' } } 
                }
            }
        };

        // 1. Attendance Trend Chart
        new Chart(document.getElementById('attendanceTrendChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($days) !!},
                datasets: [
                    { label: 'Sakit', data: {!! json_encode($attendanceTrend['S']) !!}, borderColor: '#6366f1', backgroundColor: 'rgba(99, 102, 241, 0.1)', fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3 },
                    { label: 'Izin', data: {!! json_encode($attendanceTrend['I']) !!}, borderColor: '#fbbf24', backgroundColor: 'rgba(251, 191, 36, 0.1)', fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3 },
                    { label: 'Alpha', data: {!! json_encode($attendanceTrend['A']) !!}, borderColor: '#f43f5e', backgroundColor: 'rgba(244, 63, 94, 0.1)', fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', align: 'end', labels: { boxWidth: 8, usePointStyle: true, font: { weight: 'bold', size: 10 } } } },
                scales: chartConfig.scales
            }
        });

        // 2. Journal Status Chart
        new Chart(document.getElementById('kepsekJournalChart'), {
            type: 'doughnut',
            data: {
                labels: ['Reviewed', 'Submitted', 'Draft'],
                datasets: [{
                    data: [{{ $journalStatus['reviewed'] }}, {{ $journalStatus['submitted'] }}, {{ $journalStatus['draft'] }}],
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
                    borderWidth: 4,
                    borderColor: '#ffffff',
                    hoverOffset: 15
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, cutout: '75%' }
        });

        // 3. Teacher Performance
        new Chart(document.getElementById('teacherPerformanceChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($topTeachers->pluck('name')) !!},
                datasets: [{
                    label: 'Total Jurnal',
                    data: {!! json_encode($topTeachers->pluck('count')) !!},
                    backgroundColor: '#6366f1',
                    borderRadius: 8,
                    barThickness: 20
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: chartConfig.scales
            }
        });
    </script>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="font-bold text-gray-800"><i class="fa-solid fa-clock-rotate-left text-indigo-500 mr-2"></i>Aktivitas
                Pengisian Jurnal Terbaru</h2>
            <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Lihat Semua &rarr;</a>
        </div>

        @if($jurnalTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="py-3 px-6 font-semibold">Nama Guru</th>
                            <th class="py-3 px-6 font-semibold">Kelas & Mapel</th>
                            <th class="py-3 px-6 font-semibold">Waktu Submit</th>
                            <th class="py-3 px-6 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-700">
                        @foreach($jurnalTerbaru as $jurnal)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mr-3 text-xs">
                                            {{ substr($jurnal->schedule->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-semibold text-gray-800">{{ $jurnal->schedule->user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-gray-800">{{ $jurnal->schedule->subject->name }}</p>
                                    <p class="text-xs text-gray-500">Kelas {{ $jurnal->schedule->classroom->name }}</p>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-gray-500">
                                    {{ $jurnal->created_at->diffForHumans() }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Terekam</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-10 text-center">
                <i class="fa-regular fa-folder-open text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Belum ada guru yang mengisi jurnal hari ini.</p>
            </div>
        @endif
    </div>
@endsection