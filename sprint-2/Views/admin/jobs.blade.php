@extends('layouts.app')
@section('title', 'Kelola Job - Admin Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Mobile Sticky Header (Hidden on Desktop) -->
    <div class="md:hidden bg-white/90 backdrop-blur-md px-5 pt-8 pb-3 border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-md mx-auto space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] transition-colors">
                        <i class="fas fa-arrow-left text-xs"></i>
                    </a>
                    <h1 class="font-serif text-lg font-bold text-gray-900">Kelola Job</h1>
                </div>
                <a href="{{ route('admin.jobs.create') }}" class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-3.5 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fas fa-plus text-[10px]"></i> Tambah Job
                </a>
            </div>

            <!-- Stats Ringkas Mobile -->
            <div class="grid grid-cols-3 gap-2 pt-1">
                <div class="bg-[#FAF5F0] rounded-2xl p-2.5 text-center border border-gray-100">
                    <p class="text-[9px] text-gray-400 uppercase font-semibold">Total Job</p>
                    <p class="font-serif text-base font-bold text-gray-900">{{ $jobs->count() }}</p>
                </div>
                <div class="bg-[#FAF5F0] rounded-2xl p-2.5 text-center border border-gray-100">
                    <p class="text-[9px] text-gray-400 uppercase font-semibold">Job Aktif</p>
                    <p class="font-serif text-base font-bold text-emerald-600">{{ $jobs->where('status', 'open')->count() }}</p>
                </div>
                <div class="bg-[#FAF5F0] rounded-2xl p-2.5 text-center border border-gray-100">
                    <p class="text-[9px] text-gray-400 uppercase font-semibold">Selesai</p>
                    <p class="font-serif text-base font-bold text-gray-500">{{ $jobs->where('status', '!=', 'open')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-7xl on desktop -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Page Header (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div>
                <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#8B1F33]">Dashboard</a>
                    <span>/</span>
                    <span class="text-gray-700 font-semibold">Kelola Job</span>
                </div>
                <h1 class="font-serif text-2xl font-bold text-gray-900">Manajemen Lowongan Kampanye</h1>
                <p class="text-xs text-gray-500 mt-1">Pantau dan kelola seluruh penawaran kerja sama endorsement yang diterbitkan oleh Brand.</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Desktop Stats Pills -->
                <div class="flex items-center gap-3 bg-[#FAF5F0] p-2 rounded-2xl border border-gray-100">
                    <div class="px-3 py-1 text-center">
                        <span class="text-[10px] text-gray-400 uppercase font-bold block">Total Job</span>
                        <span class="font-serif text-base font-bold text-gray-900">{{ $jobs->count() }}</span>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div class="px-3 py-1 text-center">
                        <span class="text-[10px] text-gray-400 uppercase font-bold block">Aktif</span>
                        <span class="font-serif text-base font-bold text-emerald-600">{{ $jobs->where('status', 'open')->count() }}</span>
                    </div>
                    <div class="w-px h-8 bg-gray-200"></div>
                    <div class="px-3 py-1 text-center">
                        <span class="text-[10px] text-gray-400 uppercase font-bold block">Selesai</span>
                        <span class="font-serif text-base font-bold text-gray-500">{{ $jobs->where('status', '!=', 'open')->count() }}</span>
                    </div>
                </div>

                <a href="{{ route('admin.jobs.create') }}" class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-4 py-3 rounded-2xl flex items-center gap-2 shadow-sm transition-all">
                    <i class="fas fa-plus"></i> Tambah Job Baru
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-xs">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Daftar Job: 1 Kolom di Mobile, 2 Kolom di Tablet, 3 Kolom di Desktop -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
            @forelse($jobs as $job)
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[10px] font-bold text-[#8B1F33] uppercase tracking-wider bg-[#8B1F33]/5 px-2.5 py-0.5 rounded-full border border-[#8B1F33]/10">
                                {{ $job->brand->brandProfile->company_name ?? $job->brand->name ?? 'Brand Partner' }}
                            </span>

                            <span class="text-[9px] font-bold px-2.5 py-1 rounded-full uppercase
                                {{ $job->status === 'open' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $job->status }}
                            </span>
                        </div>

                        <h3 class="font-serif font-bold text-gray-900 text-sm md:text-base leading-snug line-clamp-2">
                            {{ $job->title }}
                        </h3>

                        <p class="text-xs text-gray-500 line-clamp-2">
                            {{ $job->description }}
                        </p>

                        <div class="flex flex-wrap items-center gap-2 pt-1 text-[10px] text-gray-400">
                            <span class="bg-[#FAF5F0] px-2 py-0.5 rounded-md border border-gray-200 text-gray-600 font-medium">
                                <i class="fas fa-tag text-[#8B1F33] mr-1"></i> {{ $job->category->name ?? 'Umum' }}
                            </span>
                            <span class="bg-[#FAF5F0] px-2 py-0.5 rounded-md border border-gray-200 text-gray-600 font-medium">
                                <i class="fab fa-{{ strtolower($job->platform ?? 'instagram') }} text-[#8B1F33] mr-1"></i> {{ ucfirst($job->platform ?? 'Instagram') }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] text-gray-400 uppercase font-medium">Kompensasi</p>
                            <p class="text-sm font-bold text-[#8B1F33] font-serif">
                                Rp {{ number_format($job->compensation, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Toggle Status Job -->
                            <form action="{{ route('admin.jobs.status', $job->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="{{ $job->status === 'open' ? 'closed' : 'open' }}">
                                <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded-xl border {{ $job->status === 'open' ? 'border-amber-300 text-amber-700 bg-amber-50 hover:bg-amber-100' : 'border-emerald-300 text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }} transition-colors">
                                    {{ $job->status === 'open' ? 'Tutup' : 'Buka' }}
                                </button>
                            </form>

                            <a href="{{ route('jobs.show', $job->id) }}" class="text-xs text-white bg-gray-900 hover:bg-[#8B1F33] font-bold px-3 py-1.5 rounded-xl transition-colors">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-12 text-center text-gray-400 border border-gray-100">
                    <i class="fas fa-briefcase text-4xl mb-3 text-[#8B1F33]/20"></i>
                    <p class="text-sm font-medium text-gray-600">Belum ada job terdaftar dalam sistem.</p>
                    <a href="{{ route('admin.jobs.create') }}" class="inline-block mt-4 text-xs text-white bg-[#8B1F33] font-bold px-4 py-2 rounded-xl">
                        + Tambah Job Baru Sekarang
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Bottom Navigation Bar (Visible ONLY on Mobile < md) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 z-50 auto-hide-nav">
    <div class="max-w-md mx-auto flex justify-around items-center py-2.5 px-3">
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-pie text-sm"></i>
            </div>
            <span class="text-[10px]">Beranda</span>
        </a>

        <a href="{{ route('admin.jobs.index') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Job</span>
        </a>

        <a href="{{ route('admin.requests.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-handshake text-sm"></i>
            </div>
            <span class="text-[10px]">Permintaan</span>
        </a>

        <a href="{{ route('admin.kols.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-sm"></i>
            </div>
            <span class="text-[10px]">KOL</span>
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
