@extends('layouts.pelapor')

@section('title', 'Dashboard')

@section('content')

    @php
        $user = auth()->user();
        $firstName = explode(' ', trim($user->name))[0];
    @endphp

    {{-- BUNGKUS DENGAN MAX-WIDTH AGAR RAPI DI TENGAH --}}
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- ==================== WELCOME BANNER (FIXED BACKGROUND) ==================== --}}
        <div class="relative rounded-2xl p-6 sm:p-8 text-white shadow-md overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-6"
             style="background: linear-gradient(to right, #1e3a8a, #2563eb);">
            
            {{-- Dekorasi Background --}}
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full pointer-events-none" style="filter: blur(40px);"></div>
            <div class="absolute right-32 -bottom-12 w-32 h-32 bg-white/10 rounded-full pointer-events-none" style="filter: blur(24px);"></div>

            <div class="relative z-10">
                <h2 class="text-2xl lg:text-3xl font-bold mb-2 text-white">Halo, {{ $firstName }}! 👋</h2>
                <p class="text-blue-100 text-sm sm:text-base max-w-lg leading-relaxed">
                    Selamat datang di Dashboard Pelapor. Pantau terus status pengaduan sarana yang kamu ajukan atau laporkan kerusakan baru di sini.
                </p>
            </div>
            
            <div class="relative z-10 shrink-0">
                <a href="{{ route('pelapor.pengaduan.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-white text-[#1e3a8a] text-sm font-bold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-sm"
                   style="color: #1e3a8a;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    AJUKAN PENGADUAN
                </a>
            </div>
        </div>

        <x-alert type="success" />

        {{-- ==================== STAT CARDS ==================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
            <x-stat-card label="Pending" :value="$stats['pending']" color="orange" />
            <x-stat-card label="Sedang Diproses" :value="$stats['approved']" color="blue-light" />
            <x-stat-card label="Selesai" :value="$stats['selesai']" color="green" />
        </div>

        {{-- ==================== RIWAYAT PENGADUAN (ASYNC C3 & C4) ==================== --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mt-4">
            
            {{-- Header & Kontrol Pencarian Asinkron --}}
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Riwayat Pengaduan Saya</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Filter atau cari pengaduan secara langsung tanpa memuat ulang halaman.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari lokasi atau kategori..."
                        class="px-3 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none w-full sm:w-52"
                    >
                    <select
                        id="statusFilter"
                        class="px-3 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:border-blue-500 outline-none"
                    >
                        <option value="">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Sedang Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <button
                        type="button"
                        id="btnSimulateError"
                        title="Uji penanganan galat server"
                        class="px-3 py-2 text-xs font-medium rounded-lg border border-red-200 text-red-600 bg-red-50 hover:bg-red-100 transition"
                    >
                        Tes Error
                    </button>
                </div>
            </div>

            {{-- C4 STATE 1: LOADING --}}
            <div id="loadingState" class="hidden py-12 text-center">
                <div class="inline-block w-7 h-7 border-4 border-blue-200 border-t-[#1e3a8a] rounded-full animate-spin mb-2"></div>
                <p class="text-sm font-medium text-slate-600">Memuat data pengaduan dari server...</p>
            </div>

            {{-- C4 STATE 2: ERROR --}}
            <div id="errorState" class="hidden py-10 px-6 text-center">
                <div class="max-w-md mx-auto rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                    <p class="font-semibold text-sm">Gagal Memuat Data</p>
                    <p id="errorMessage" class="text-xs mt-1">Terjadi kesalahan jaringan saat menghubungi server.</p>
                    <button type="button" id="btnRetry" class="mt-3 px-4 py-1.5 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700">
                        Coba Lagi
                    </button>
                </div>
            </div>

            {{-- C4 STATE 3: EMPTY --}}
            <div id="emptyState" class="{{ $riwayat->isEmpty() ? '' : 'hidden' }} py-12">
                <x-empty-state
                    title="Data pengaduan tidak ditemukan"
                    message="Belum ada pengaduan yang sesuai dengan kata kunci atau filter yang dipilih."
                />
            </div>

            {{-- TABEL DATA --}}
            <div id="tableWrapper" class="{{ $riwayat->isEmpty() ? 'hidden' : '' }}">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50">
                                <th class="text-xs font-semibold uppercase tracking-wider text-slate-500 py-4 px-6 w-36">Tanggal</th>
                                <th class="text-xs font-semibold uppercase tracking-wider text-slate-500 py-4 px-6">Lokasi</th>
                                <th class="text-xs font-semibold uppercase tracking-wider text-slate-500 py-4 px-6">Kategori</th>
                                <th class="text-xs font-semibold uppercase tracking-wider text-slate-500 py-4 px-6 w-32">Status</th>
                                <th class="text-right text-xs font-semibold uppercase tracking-wider text-slate-500 py-4 px-6 w-24">Detail</th>
                            </tr>
                        </thead>
                        <tbody id="pengaduanTableBody">
                            @foreach ($riwayat as $p)
                                <tr class="border-b border-slate-100 last:border-b-0 hover:bg-slate-50 transition">
                                    <td class="py-4 px-6 text-slate-600 whitespace-nowrap font-medium">
                                        {{ $p->created_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <a href="{{ route('pelapor.pengaduan.show', $p) }}"
                                           class="text-[#1e3a8a] hover:underline font-semibold block">
                                            {{ $p->lokasi->nama_lokasi }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-6 text-slate-600">{{ $p->kategori->nama_kategori }}</td>
                                    <td class="py-4 px-6"><x-status-badge :status="$p->status" /></td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <a href="{{ route('pelapor.pengaduan.show', $p) }}"
                                           class="inline-flex items-center gap-1 text-[#1e3a8a] hover:text-blue-800 text-sm font-semibold transition">
                                            Lihat &rsaquo;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="paginationWrapper" class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
                    {{ $riwayat->links() }}
                </div>
            </div>
        </div>

    </div>

    <script>
        const searchUrl = "{{ route('pelapor.pengaduan.search') }}";
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const btnSimulateError = document.getElementById('btnSimulateError');
        const btnRetry = document.getElementById('btnRetry');

        const loadingState = document.getElementById('loadingState');
        const errorState = document.getElementById('errorState');
        const errorMessage = document.getElementById('errorMessage');
        const emptyState = document.getElementById('emptyState');
        const tableWrapper = document.getElementById('tableWrapper');
        const tableBody = document.getElementById('pengaduanTableBody');
        const paginationWrapper = document.getElementById('paginationWrapper');

        let debounceTimer;

        function renderStatusBadge(status) {
            const styles = {
                pending: 'bg-amber-100 text-amber-800',
                approved: 'bg-blue-100 text-blue-800',
                selesai: 'bg-emerald-100 text-emerald-800',
                rejected: 'bg-red-100 text-red-800'
            };
            const labels = {
                pending: 'Pending',
                approved: 'Diproses',
                selesai: 'Selesai',
                rejected: 'Ditolak'
            };
            const cls = styles[status] || 'bg-slate-100 text-slate-700';
            const lbl = labels[status] || status;
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ${cls}">${lbl}</span>`;
        }

        async function fetchPengaduan(simulateError = false) {
            loadingState.classList.remove('hidden');
            errorState.classList.add('hidden');
            emptyState.classList.add('hidden');
            tableWrapper.classList.add('hidden');
            paginationWrapper.classList.add('hidden');

            const params = new URLSearchParams({
                q: searchInput.value.trim(),
                status: statusFilter.value,
                simulate_error: simulateError ? '1' : '0'
            });

            try {
                const response = await fetch(`${searchUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server merespons dengan status ${response.status}`);
                }

                const result = await response.json();
                const items = result.data || [];

                loadingState.classList.add('hidden');

                if (items.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }

                tableBody.innerHTML = items.map(item => `
                    <tr class="border-b border-slate-100 last:border-b-0 hover:bg-slate-50 transition">
                        <td class="py-4 px-6 text-slate-600 whitespace-nowrap font-medium">${item.tanggal}</td>
                        <td class="py-4 px-6">
                            <a href="${item.detail_url}" class="text-[#1e3a8a] hover:underline font-semibold block">${item.lokasi}</a>
                        </td>
                        <td class="py-4 px-6 text-slate-600">${item.kategori}</td>
                        <td class="py-4 px-6">${renderStatusBadge(item.status)}</td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <a href="${item.detail_url}" class="inline-flex items-center gap-1 text-[#1e3a8a] hover:text-blue-800 text-sm font-semibold transition">
                                Lihat &rsaquo;
                            </a>
                        </td>
                    </tr>
                `).join('');

                tableWrapper.classList.remove('hidden');
            } catch (err) {
                loadingState.classList.add('hidden');
                errorMessage.textContent = err.message || 'Gagal mengambil data dari server.';
                errorState.classList.remove('hidden');
            }
        }

        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchPengaduan(false), 300);
        });

        statusFilter.addEventListener('change', () => fetchPengaduan(false));
        btnSimulateError.addEventListener('click', () => fetchPengaduan(true));
        btnRetry.addEventListener('click', () => fetchPengaduan(false));
    </script>

@endsection