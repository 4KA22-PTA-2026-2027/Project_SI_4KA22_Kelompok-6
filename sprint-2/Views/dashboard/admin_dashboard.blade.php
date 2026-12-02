@extends('layouts.app')
@section('title', 'Dashboard Admin - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Mobile Sticky Header (Hidden on Desktop because Desktop Top Navbar exists) -->
    <div class="md:hidden bg-white/95 backdrop-blur-md px-5 pt-8 pb-3.5 border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('profile') }}" class="relative group">
                    <div class="w-11 h-11 bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-md ring-2 ring-[#8B1F33]/20">
                        {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-white"></span>
                </a>
                <div>
                    <h1 class="font-serif text-base font-bold text-gray-900 leading-tight">
                        Selamat datang, {{ auth()->user()->name ?? 'Admin' }}
                    </h1>
                    <p class="text-[11px] text-[#8B1F33] font-semibold flex items-center gap-1 mt-0.5">
                        <i class="fas fa-shield-alt text-[10px]"></i> Super Administrator
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.notifications') }}"
                   class="w-10 h-10 rounded-full bg-[#FAF5F0] border border-gray-200/80 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] hover:border-[#8B1F33]/30 transition-all relative">
                    <i class="fas fa-bell text-sm"></i>
                    @if($pendingApplications > 0)
                        <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-[#8B1F33] rounded-full ring-2 ring-white"></span>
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
                    {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-serif text-2xl font-bold text-gray-900">Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}</h1>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                            Aktif
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Kelola seluruh aktivitas platform Siapamau: persetujuan kerja sama, kurasi talenta KOL, dan pengawasan kampanye Brand.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.jobs.create') }}"
                   class="bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Job Baru
                </a>
                <a href="{{ route('admin.requests.index') }}"
                   class="bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-handshake"></i> Verifikasi Pengajuan
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-xs">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Stat Cards: 2 Kolom di Mobile, 4 Kolom di Desktop -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            <!-- Total KOL -->
            <a href="{{ route('admin.kols.index') }}"
               class="bg-white rounded-3xl p-4 md:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all block group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] md:text-xs font-semibold text-gray-400 uppercase tracking-wider">Total KOL</span>
                    <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 text-[#8B1F33] flex items-center justify-center text-xs group-hover:bg-[#8B1F33] group-hover:text-white transition-all">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <p class="font-serif text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">{{ $totalKols }}</p>
                <span class="text-[10px] md:text-xs text-emerald-600 font-semibold flex items-center gap-1 mt-1.5">
                    <i class="fas fa-check-circle text-[9px]"></i> Kreator Terdaftar
                </span>
            </a>

            <!-- Job Aktif -->
            <a href="{{ route('admin.jobs.index') }}"
               class="bg-white rounded-3xl p-4 md:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all block group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] md:text-xs font-semibold text-gray-400 uppercase tracking-wider">Job Aktif</span>
                    <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xs group-hover:bg-amber-500 group-hover:text-white transition-all">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
                <p class="font-serif text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">{{ $totalJobs }}</p>
                <span class="text-[10px] md:text-xs text-amber-600 font-semibold flex items-center gap-1 mt-1.5">
                    <i class="fas fa-bolt text-[9px]"></i> Kampanye Berjalan
                </span>
            </a>

            <!-- Permintaan Baru -->
            <a href="{{ route('admin.requests.index') }}"
               class="bg-white rounded-3xl p-4 md:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all block group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] md:text-xs font-semibold text-gray-400 uppercase tracking-wider">Permintaan Baru</span>
                    <div class="w-8 h-8 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-xs group-hover:bg-rose-500 group-hover:text-white transition-all">
                        <i class="fas fa-handshake"></i>
                    </div>
                </div>
                <p class="font-serif text-3xl md:text-4xl font-bold text-[#8B1F33] tracking-tight">{{ $pendingApplications }}</p>
                <span class="text-[10px] md:text-xs text-rose-600 font-semibold flex items-center gap-1 mt-1.5">
                    <i class="fas fa-clock text-[9px]"></i> Menunggu Review
                </span>
            </a>

            <!-- Brand Partner -->
            <a href="{{ route('admin.brands.index') }}"
               class="bg-white rounded-3xl p-4 md:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all block group">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] md:text-xs font-semibold text-gray-400 uppercase tracking-wider">Brand Partner</span>
                    <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-xs group-hover:bg-purple-500 group-hover:text-white transition-all">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                <p class="font-serif text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">{{ $totalBrands }}</p>
                <span class="text-[10px] md:text-xs text-purple-600 font-semibold flex items-center gap-1 mt-1.5">
                    <i class="fas fa-certificate text-[9px]"></i> Klien Perusahaan
                </span>
            </a>
        </div>

        <!-- Desktop 2-Column Grid (Left: Permintaan Kerja Sama, Right: Job Aktif & Widget) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Kolom Kiri: Permintaan Kerja Sama (7 Kolom di Desktop) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-5 md:p-6 border border-gray-100 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div>
                        <h2 class="font-serif text-base md:text-lg font-bold text-gray-900">Permintaan Kerja Sama</h2>
                        <p class="text-[11px] md:text-xs text-gray-400">Pengajuan kolaborasi antara Brand dan KOL yang butuh verifikasi</p>
                    </div>
                    <a href="{{ route('admin.requests.index') }}" class="text-xs font-bold text-[#8B1F33] hover:underline flex items-center gap-1">
                        Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

                <div class="space-y-3.5">
                    @forelse($recentApplications as $app)
                        <div class="bg-[#FAF5F0] rounded-2xl p-4 border border-gray-100 space-y-3 hover:bg-white hover:shadow-sm transition-all">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#8B1F33] to-[#B5374F] text-white flex items-center justify-center font-bold text-xs shadow-xs">
                                        {{ strtoupper(substr($app->job->brand->name ?? 'B', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h3 class="text-xs md:text-sm font-bold text-gray-900">{{ $app->job->brand->name ?? 'Brand Partner' }}</h3>
                                        <p class="text-[11px] md:text-xs text-gray-500 font-medium truncate max-w-[200px] md:max-w-xs">{{ $app->job->title ?? 'Kampanye Baru' }}</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase
                                    {{ $app->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($app->status === 'accepted' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $app->status === 'pending' ? 'Menunggu' : ($app->status === 'accepted' ? 'Disetujui' : 'Ditolak') }}
                                </span>
                            </div>

                            <div class="text-xs text-gray-600 bg-white/80 p-2.5 rounded-xl flex items-center justify-between border border-gray-100/60">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-user-circle text-gray-400"></i>
                                    KOL: <strong class="text-gray-800">{{ $app->kol->name ?? 'KOL Creator' }}</strong>
                                </span>
                                <span class="font-bold text-[#8B1F33]">
                                    Rp {{ number_format($app->job->compensation ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Action Buttons Sesuai Mockup Figma -->
                            @if($app->status === 'pending')
                                <div class="flex gap-2 pt-1">
                                    <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit"
                                                class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-bold py-2 rounded-xl transition-all shadow-xs flex items-center justify-center gap-1.5">
                                            <i class="fas fa-check text-[10px]"></i> Terima Kolaborasi
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit"
                                                class="w-full bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 text-xs font-bold py-2 rounded-xl transition-all flex items-center justify-center gap-1.5">
                                            <i class="fas fa-times text-[10px]"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <p class="text-xs text-gray-500 font-medium">Belum ada pengajuan kerja sama baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Kolom Kanan: Job Aktif & Pintasan Sistem (5 Kolom di Desktop) -->
            <div class="lg:col-span-5 space-y-6">

                <!-- Section Job Aktif -->
                <div class="bg-white rounded-3xl p-5 md:p-6 border border-gray-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div>
                            <h2 class="font-serif text-base md:text-lg font-bold text-gray-900">Job Aktif</h2>
                            <p class="text-[11px] md:text-xs text-gray-400">Kampanye terbuka untuk dilamar</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.jobs.create') }}" class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-2.5 py-1 rounded-full flex items-center gap-1 shadow-xs transition-colors">
                                <i class="fas fa-plus text-[9px]"></i> Tambah
                            </a>
                            <a href="{{ route('admin.jobs.index') }}" class="text-xs font-bold text-[#8B1F33] hover:underline flex items-center gap-1">
                                Semua <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse($recentJobs as $job)
                            <div class="flex items-center justify-between p-3.5 bg-[#FAF5F0] hover:bg-white rounded-2xl border border-gray-100 transition-all hover:shadow-xs">
                                <div class="space-y-1 min-w-0 pr-2">
                                    <h3 class="text-xs md:text-sm font-bold text-gray-900 leading-snug truncate">{{ $job->title }}</h3>
                                    <p class="text-[11px] text-gray-500">
                                        {{ $job->brand->name ?? 'Brand Partner' }} · <span class="font-bold text-gray-800">Rp {{ number_format($job->compensation, 0, ',', '.') }}</span>
                                    </p>
                                    <span class="inline-block text-[9px] font-semibold text-gray-600 bg-white px-2 py-0.5 rounded-md border border-gray-200">
                                        <i class="fab fa-{{ strtolower($job->platform ?? 'instagram') }} text-[#8B1F33] mr-1"></i> {{ ucfirst($job->platform ?? 'Instagram') }}
                                    </span>
                                </div>
                                <a href="{{ route('admin.jobs.index') }}" class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] hover:border-[#8B1F33] transition-all flex-shrink-0">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 text-center py-4">Belum ada job aktif.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Desktop Quick Actions Box -->
                <div class="bg-gradient-to-br from-[#8B1F33] to-[#A22841] rounded-3xl p-5 text-white shadow-md space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-white/80">Pintasan Cepat</span>
                        <i class="fas fa-bolt text-amber-300"></i>
                    </div>
                    <p class="text-xs text-white/90">Akses cepat menu administratif yang paling sering digunakan:</p>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('admin.kols.index') }}" class="bg-white/15 hover:bg-white/25 rounded-xl p-2.5 text-center transition-colors">
                            <i class="fas fa-users text-sm mb-1 block"></i>
                            <span class="text-[11px] font-semibold">Cari KOL</span>
                        </a>
                        <a href="{{ route('admin.brands.index') }}" class="bg-white/15 hover:bg-white/25 rounded-xl p-2.5 text-center transition-colors">
                            <i class="fas fa-building text-sm mb-1 block"></i>
                            <span class="text-[11px] font-semibold">Data Brand</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- Bottom Navigation Bar (Visible ONLY on Mobile < md) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 z-50 auto-hide-nav">
    <div class="max-w-md mx-auto flex justify-around items-center py-2.5 px-3">
        <!-- 1. Beranda (Active) -->
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
                <i class="fas fa-chart-pie text-sm"></i>
            </div>
            <span class="text-[10px]">Beranda</span>
        </a>

        <!-- 2. Kelola Job -->
        <a href="{{ route('admin.jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Job</span>
        </a>

        <!-- 3. Permintaan / Verifikasi -->
        <a href="{{ route('admin.requests.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors relative">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-handshake text-sm"></i>
            </div>
            <span class="text-[10px]">Permintaan</span>
            @if($pendingApplications > 0)
                <span class="absolute top-1 right-2 w-2 h-2 rounded-full bg-[#8B1F33]"></span>
            @endif
        </a>

        <!-- 4. Data KOL -->
        <a href="{{ route('admin.kols.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-sm"></i>
            </div>
            <span class="text-[10px]">KOL</span>
        </a>

        <!-- 5. Profil Admin -->
        <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-sm"></i>
            </div>
            <span class="text-[10px]">Profil</span>
        </a>
    </div>
</nav>
@endsection
