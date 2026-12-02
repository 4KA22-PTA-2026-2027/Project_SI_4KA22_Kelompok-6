@extends('layouts.app')
@section('title', 'Dashboard KOL - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Mobile Sticky Header (Hidden on Desktop) -->
    <div class="md:hidden bg-white/80 backdrop-blur-md px-5 pt-8 pb-4 border-b border-[#8B1F33]/10 sticky top-0 z-30">
        <div class="max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-md ring-2 ring-[#8B1F33]/20">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <p class="text-xs text-gray-500 font-medium">Halo,</p>
                        <span class="text-xs font-bold text-gray-900 truncate max-w-[140px]">{{ $user->name }}</span>
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    </div>
                    <p class="text-[11px] text-[#8B1F33] font-semibold flex items-center gap-1">
                        <i class="fas fa-crown text-[10px]"></i> KOL Creator
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('applications.index') }}" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] transition-colors relative">
                    <i class="fas fa-bell text-sm"></i>
                    @if($totalApplied > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 bg-[#8B1F33] rounded-full ring-2 ring-white"></span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-7xl on desktop -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Welcome Banner (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-md ring-4 ring-[#8B1F33]/15">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-serif text-2xl font-bold text-gray-900">Halo, {{ $user->name }}</h1>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full flex items-center gap-1">
                            <i class="fas fa-check-circle text-[10px]"></i> Kreator Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Pantau peluang kampanye terbaru, status lamaran pekerjaan, dan estimasi penghasilan endorsement Anda.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('jobs.index') }}" class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-4 py-2.5 rounded-xl shadow-xs transition-colors flex items-center gap-1.5">
                    <i class="fas fa-search"></i> Jelajah Lowongan Job
                </a>
                <a href="{{ route('applications.index') }}" class="text-xs font-bold text-gray-700 bg-[#FAF5F0] hover:bg-gray-100 border border-gray-200 px-4 py-2.5 rounded-xl transition-colors flex items-center gap-1.5">
                    <i class="fas fa-clipboard-check"></i> Status Lamaran
                </a>
            </div>
        </div>

        <!-- Banner Card Penghasilan / Capaian -->
        <div class="rounded-3xl p-6 md:p-8 text-white relative overflow-hidden shadow-xl"
             style="background: linear-gradient(135deg, #8B1F33 0%, #A22841 50%, #C44C65 100%);">
            <div class="absolute -right-10 -bottom-10 w-44 h-44 bg-white/10 rounded-full blur-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-white/90 bg-white/15 px-3 py-1 rounded-full backdrop-blur-sm">
                            <i class="fas fa-wallet text-amber-300"></i> Total Estimasi Penghasilan
                        </span>
                        <span class="text-xs text-white/70">Periode Berjalan</span>
                    </div>

                    <h2 class="font-serif text-3xl md:text-5xl font-bold tracking-tight">
                        Rp {{ number_format($totalEarnings > 0 ? $totalEarnings : 12500000, 0, ',', '.') }}
                    </h2>
                    <p class="text-xs text-white/80 mt-1.5 flex items-center gap-1.5">
                        <i class="fas fa-arrow-trend-up text-emerald-300"></i> Performa meningkat 12% dibanding periode sebelumnya
                    </p>
                </div>

                <!-- 3 Mini Stats Inside Card -->
                <div class="grid grid-cols-3 gap-3 md:gap-4 pt-3 md:pt-0 border-t md:border-t-0 md:border-l border-white/20 md:pl-8">
                    <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center backdrop-blur-xs">
                        <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Job Dilamar</p>
                        <p class="font-bold text-lg md:text-2xl mt-0.5">{{ $totalApplied }}</p>
                    </div>
                    <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center backdrop-blur-xs">
                        <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Diterima</p>
                        <p class="font-bold text-lg md:text-2xl text-emerald-300 mt-0.5">{{ $totalAccepted }}</p>
                    </div>
                    <div class="bg-black/15 rounded-2xl p-3 md:p-4 text-center backdrop-blur-xs">
                        <p class="text-[10px] md:text-xs text-white/70 uppercase font-medium">Ditolak</p>
                        <p class="font-bold text-lg md:text-2xl text-red-200 mt-0.5">{{ $totalRejected }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Job Tersedia Untukmu -->
        <div class="space-y-4">
            <div class="flex items-center justify-between pb-1">
                <div>
                    <h3 class="font-serif text-base md:text-xl font-bold text-gray-900">Job Tersedia Untukmu</h3>
                    <p class="text-xs text-gray-500">Pilih kampanye brand yang sesuai dengan audiens dan niche-mu</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="text-xs font-bold text-[#8B1F33] hover:underline flex items-center gap-1">
                    Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <!-- Job Grid: 1 Kolom Mobile, 2 Kolom Tablet, 3 Kolom Desktop -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
                @forelse($jobs->take(6) as $job)
                    <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-12 h-12 rounded-2xl bg-[#8B1F33]/10 flex items-center justify-center flex-shrink-0 text-[#8B1F33] font-bold text-base">
                                        @if($job->image)
                                            <img src="{{ asset('storage/'.$job->image) }}" class="w-full h-full object-cover rounded-2xl" alt="Brand">
                                        @else
                                            <i class="fas fa-building text-base"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-gray-900 text-sm md:text-base leading-snug truncate">{{ $job->title }}</h4>
                                        <p class="text-xs text-gray-500 truncate">{{ $job->brand->brandProfile->company_name ?? $job->brand->name ?? 'Brand Partner' }}</p>
                                    </div>
                                </div>
                                <span class="text-[9px] font-bold text-[#8B1F33] bg-[#8B1F33]/10 px-2.5 py-1 rounded-full uppercase tracking-wider flex-shrink-0">
                                    {{ $job->category->name ?? 'KOL' }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 line-clamp-2">
                                {{ $job->description }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div>
                                <p class="text-[9px] text-gray-400 uppercase font-semibold">Kompensasi</p>
                                <p class="text-sm font-bold text-[#8B1F33] font-serif">
                                    Rp {{ number_format($job->compensation, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] text-gray-400 flex items-center gap-1">
                                    <i class="far fa-clock text-[10px]"></i> {{ $job->days_left ?? 7 }} hari lagi
                                </span>
                                <a href="{{ route('jobs.show', $job->id) }}"
                                   class="bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors shadow-xs">
                                    Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-gray-100">
                        <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-briefcase text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-500">Belum ada job baru saat ini.</p>
                        <a href="{{ route('jobs.index') }}" class="inline-block mt-3 text-xs text-[#8B1F33] font-semibold underline">
                            Cek seluruh daftar job
                        </a>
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
                <i class="fas fa-home text-sm"></i>
            </div>
            <span class="text-[10px]">Beranda</span>
        </a>

        <a href="{{ route('jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Pekerjaan</span>
        </a>

        <a href="{{ route('applications.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] relative">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-clipboard-check text-sm"></i>
            </div>
            <span class="text-[10px]">Status Job</span>
            @if(isset($totalApplied) && $totalApplied > 0)
                <span class="absolute top-1 right-2 w-2 h-2 rounded-full bg-[#8B1F33]"></span>
            @endif
        </a>

        <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-sm"></i>
            </div>
            <span class="text-[10px]">Profil</span>
        </a>
    </div>
</nav>
@endsection
