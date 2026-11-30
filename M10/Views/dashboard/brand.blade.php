@extends('layouts.app')
@section('title', 'Dashboard Brand - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Sticky Header (Mobile Only) -->
    <div class="md:hidden bg-white/90 backdrop-blur-md px-5 pt-8 pb-3 border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-md mx-auto space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-md ring-2 ring-[#8B1F33]/20">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <p class="text-xs text-gray-500 font-medium">Halo,</p>
                            <span class="text-xs font-bold text-gray-900 truncate max-w-[140px]">{{ $user->brandProfile->company_name ?? $user->name }}</span>
                        </div>
                        <p class="text-[11px] text-[#8B1F33] font-semibold flex items-center gap-1">
                            <i class="fas fa-building text-[10px]"></i> Brand Partner
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="#riwayat-pengajuan" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] transition-colors relative">
                        <i class="fas fa-bell text-sm"></i>
                        @if($totalApplications > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 bg-[#8B1F33] rounded-full ring-2 ring-white"></span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Title & Slogan Mobile -->
            <div>
                <h1 class="font-serif text-lg font-bold text-gray-900 leading-snug">Temukan Talent KOL</h1>
                <p class="text-[11px] text-gray-500">Pilih creator terbaik untuk mewakili identitas brand Anda</p>
            </div>

            <!-- Search Bar Mobile -->
            <form action="{{ route('talents.index') }}" method="GET" class="flex gap-2">
                <div class="relative flex-1">
                    <input type="text" name="search" placeholder="Cari nama talent KOL..."
                           class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>
                <button type="button" onclick="toggleFilterDrawer()"
                        class="bg-white border border-gray-200 hover:border-[#8B1F33] text-gray-700 hover:text-[#8B1F33] w-11 h-10 rounded-2xl flex items-center justify-center transition-colors flex-shrink-0 shadow-xs">
                    <i class="fas fa-sliders text-xs"></i>
                </button>
            </form>

            <!-- Category Pills Mobile -->
            <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-1 -mx-5 px-5">
                <a href="{{ route('talents.index') }}"
                   class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#8B1F33] text-white shadow-sm">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('talents.index', ['category' => $cat->id]) }}"
                       class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 transition-colors">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Content Container: max-w-md on mobile, expands to max-w-7xl on desktop -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Welcome Banner (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-md ring-4 ring-[#8B1F33]/15">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-serif text-2xl font-bold text-gray-900">
                            {{ $user->brandProfile->company_name ?? $user->name }}
                        </h1>
                        <span class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">
                            Brand Partner Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Kelola kampanye promosi, temukan kreator bertalenta, dan pantau proposal kolaborasi Anda.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('talents.index') }}" method="GET" class="relative w-64">
                    <input type="text" name="search" placeholder="Cari nama talent KOL..."
                           class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </form>
                <a href="{{ route('talents.index') }}" class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-4 py-2.5 rounded-xl shadow-xs transition-colors flex items-center gap-1.5">
                    <i class="fas fa-search text-xs"></i> Jelajah Semua KOL
                </a>
            </div>
        </div>

        <!-- Banner Ringkasan Kampanye Brand: 3 Kolom Responsif -->
        <div class="rounded-3xl p-5 md:p-6 text-white relative overflow-hidden shadow-lg"
             style="background: linear-gradient(135deg, #8B1F33 0%, #A22841 50%, #C44C65 100%);">
            <div class="flex items-center justify-between mb-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 bg-white/15 px-3 py-1 rounded-full">
                    <i class="fas fa-bullhorn text-xs"></i> Manajemen Kampanye Promosi
                </span>
                <span class="text-xs text-white/70">{{ $user->brandProfile->company_name ?? 'Brand Partner' }}</span>
            </div>

            <div class="grid grid-cols-3 gap-3 md:gap-6 pt-3 mt-2 border-t border-white/20">
                <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center">
                    <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Job Diposting</p>
                    <p class="font-bold text-xl md:text-3xl mt-0.5">{{ $totalOffers }}</p>
                </div>
                <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center">
                    <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Total Pelamar</p>
                    <p class="font-bold text-xl md:text-3xl text-amber-200 mt-0.5">{{ $totalApplications }}</p>
                </div>
                <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center">
                    <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Job Aktif</p>
                    <p class="font-bold text-xl md:text-3xl text-emerald-300 mt-0.5">{{ $activeJobs }}</p>
                </div>
            </div>
        </div>

        <!-- Section Rekomendasi Talent KOL (Grid 2 Kolom Mobile, 3-4 Kolom Desktop) -->
        <div class="space-y-4">
            <div class="flex items-center justify-between pb-1">
                <div>
                    <h3 class="font-serif text-base md:text-xl font-bold text-gray-900">Rekomendasi Talent KOL</h3>
                    <p class="text-xs text-gray-500">Creator terpilih dengan engagement dan performa tinggi</p>
                </div>
                <a href="{{ route('talents.index') }}" class="text-xs font-bold text-[#8B1F33] hover:underline flex items-center gap-1">
                    Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
                @forelse($kols as $kol)
                    <div class="bg-white rounded-3xl p-4 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <!-- Aspect Square Image -->
                            <div class="aspect-square rounded-2xl bg-gradient-to-tr from-[#FAF5F0] to-[#F5E6E8] relative overflow-hidden mb-3">
                                @if($kol->user->avatar)
                                    <img src="{{ asset('storage/'.$kol->user->avatar) }}" class="w-full h-full object-cover rounded-2xl group-hover:scale-105 transition-transform" alt="{{ $kol->user->name }}">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#8B1F33]">
                                        <div class="w-12 h-12 rounded-full bg-white shadow-xs flex items-center justify-center font-bold text-base">
                                            {{ strtoupper(substr($kol->user->name, 0, 1)) }}
                                        </div>
                                    </div>
                                @endif

                                @if($kol->category)
                                    <span class="absolute top-2 left-2 bg-black/60 backdrop-blur-xs text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">
                                        {{ $kol->category->name }}
                                    </span>
                                @endif
                            </div>

                            <h4 class="font-bold text-gray-900 text-xs md:text-sm truncate">{{ $kol->user->name }}</h4>
                            <p class="text-[10px] md:text-xs text-gray-400 mt-0.5 truncate">{{ $kol->followers ? number_format($kol->followers) : '150K+' }} Pengikut</p>
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between mt-3">
                            <div>
                                <p class="text-[9px] text-gray-400 uppercase font-semibold">Rate</p>
                                <p class="text-xs font-bold text-[#8B1F33] font-serif">
                                    Rp {{ number_format($kol->rate ?? 1500000, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('talents.show', $kol->id) }}"
                               class="bg-[#8B1F33] hover:bg-[#701828] text-white text-[10px] md:text-xs font-bold px-3 py-1.5 rounded-xl transition-colors shadow-xs">
                                Ajukan
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-8 text-center text-gray-400">
                        <p class="text-xs">Belum ada creator terdaftar.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Section Riwayat Kampanye Brand (Desktop Grid) -->
        <div id="riwayat-pengajuan" class="space-y-4 pt-4">
            <div class="flex items-center justify-between pb-1">
                <div>
                    <h3 class="font-serif text-base md:text-xl font-bold text-gray-900">Riwayat Kampanye Brand</h3>
                    <p class="text-xs text-gray-500">Pantau lowongan job yang sedang berjalan</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="text-xs font-bold text-[#8B1F33] hover:underline flex items-center gap-1">
                    Semua Job <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
                @forelse(($postedJobs ?? $jobs ?? []) as $job)
                    <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-3">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-[10px] font-bold text-[#8B1F33] uppercase tracking-wider bg-[#8B1F33]/5 px-2.5 py-0.5 rounded-full border border-[#8B1F33]/10">
                                    {{ $job->category->name ?? 'Kampanye' }}
                                </span>
                                <span class="text-[9px] font-bold px-2.5 py-1 rounded-full uppercase
                                    {{ $job->status === 'open' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $job->status === 'open' ? 'Berjalan' : 'Selesai' }}
                                </span>
                            </div>
                            <h4 class="font-serif font-bold text-gray-900 text-sm md:text-base leading-snug line-clamp-2">
                                {{ $job->title }}
                            </h4>
                            <p class="text-[11px] text-gray-400">
                                Deadline: {{ $job->deadline ? $job->deadline->format('d M Y') : '-' }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <p class="text-[9px] text-gray-400 uppercase font-medium">Kompensasi</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900 font-serif">
                                    Rp {{ number_format($job->compensation, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="fas fa-users text-xs text-[#8B1F33]"></i>
                                    <strong>{{ $job->applications->count() }}</strong> pelamar
                                </span>
                                <a href="{{ route('jobs.show', $job->id) }}" class="text-xs font-bold text-[#8B1F33] hover:underline">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-8 text-center border border-gray-100 text-gray-400">
                        <p class="text-xs text-gray-500 font-medium">Belum ada kampanye yang diajukan.</p>
                        <p class="text-[11px] text-gray-400 mt-1">Pilih talent KOL di atas untuk mengajukan kerja sama langsung.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- Bottom Navigation Bar (Visible ONLY on Mobile < md) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 z-50 auto-hide-nav">
    <div class="max-w-md mx-auto flex justify-around items-center py-2.5 px-3">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
                <i class="fas fa-search text-sm"></i>
            </div>
            <span class="text-[10px]">Cari Talent</span>
        </a>

        <a href="{{ route('jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Pekerjaan</span>
        </a>

        <a href="#riwayat-pengajuan" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-file-contract text-sm"></i>
            </div>
            <span class="text-[10px]">Riwayat</span>
        </a>

        <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-building text-sm"></i>
            </div>
            <span class="text-[10px]">Profil</span>
        </a>
    </div>
</nav>
@endsection
