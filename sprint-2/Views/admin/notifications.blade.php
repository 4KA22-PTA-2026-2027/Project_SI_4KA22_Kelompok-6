@extends('layouts.app')
@section('title', 'Pusat Notifikasi - Admin Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Sticky Bar (Mobile Only) -->
    <div class="md:hidden bg-white/95 backdrop-blur-md px-5 py-3.5 border-b border-gray-100 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('admin.dashboard') }}" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:text-[#8B1F33] transition-colors">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h1 class="font-serif text-sm font-bold text-gray-900">Pusat Notifikasi</h1>
        <div class="w-9"></div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-4xl on desktop -->
    <div class="max-w-md md:max-w-4xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Header (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] hover:bg-[#8B1F33]/10 transition-colors">
                    <i class="fas fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#8B1F33]">Dashboard</a>
                        <span>/</span>
                        <span class="text-gray-700 font-semibold">Pusat Notifikasi</span>
                    </div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">Aktivitas & Notifikasi Sistem</h1>
                </div>
            </div>

            <span class="text-xs font-bold text-[#8B1F33] bg-[#8B1F33]/10 border border-[#8B1F33]/20 px-3.5 py-1.5 rounded-full">
                {{ $pendingApplications->count() }} Permintaan Menunggu
            </span>
        </div>

        <!-- Banner Notifikasi Mobile -->
        <div class="md:hidden bg-white rounded-3xl p-4 border border-gray-100 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#8B1F33]/10 text-[#8B1F33] flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <h2 class="text-xs font-bold text-gray-900">Pemberitahuan Sistem</h2>
                    <p class="text-[10px] text-gray-400">Pembaruan aktivitas real-time platform</p>
                </div>
            </div>
            <span class="text-xs font-bold text-[#8B1F33] bg-[#8B1F33]/10 px-2.5 py-1 rounded-full">
                {{ $pendingApplications->count() }} Baru
            </span>
        </div>

        <!-- Daftar Notifikasi -->
        <div class="space-y-4">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider px-1">Aktivitas Terkini</p>

            @forelse($pendingApplications as $app)
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm space-y-3 hover:shadow-md transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-bold text-gray-900 truncate">Permintaan Kerja Sama Baru</h3>
                                <span class="text-[10px] text-gray-400 font-medium">Baru saja</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1">
                                <strong class="text-gray-800">{{ $app->kol->name ?? 'KOL' }}</strong> mengajukan lamaran untuk kampanye <strong>{{ $app->job->title ?? 'Job' }}</strong> dari <span class="text-[#8B1F33] font-semibold">{{ $app->job->brand->name ?? 'Brand' }}</span>.
                            </p>
                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                <a href="{{ route('admin.requests.index') }}"
                                   class="text-xs font-bold text-white bg-[#8B1F33] hover:bg-[#701828] px-4 py-1.5 rounded-xl shadow-xs transition-colors">
                                    Tinjau & Verifikasi
                                </a>
                                <span class="text-xs font-semibold text-gray-500">
                                    Kompensasi: <strong class="text-gray-800">Rp {{ number_format($app->job->compensation ?? 0, 0, ',', '.') }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 text-base">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900">Permintaan Kerja Sama: Beauty Glow Co.</h3>
                                <span class="text-[10px] text-gray-400">10m lalu</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1">
                                Brand Beauty Glow Co. mengajukan kampanye Serum Glowing bersama KOL Sarah Alana.
                            </p>
                            <a href="{{ route('admin.requests.index') }}" class="inline-block text-xs font-bold text-[#8B1F33] hover:underline mt-2">
                                Buka Permintaan &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse

            <!-- Notifikasi Pendaftaran KOL Baru -->
            @foreach($recentKols as $k)
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm space-y-2 hover:shadow-md transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900">Pendaftaran KOL Baru</h3>
                                <span class="text-[10px] text-gray-400">{{ $k->created_at ? $k->created_at->diffForHumans() : 'Hari ini' }}</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1">
                                Kreator <strong>{{ $k->name }}</strong> ({{ $k->email }}) telah bergabung dan siap menerima tawaran kampanye.
                            </p>
                            <a href="{{ route('admin.kols.index') }}" class="inline-block text-xs font-bold text-[#8B1F33] hover:underline mt-2">
                                Lihat Profil KOL &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Notifikasi Kampanye / Job Baru -->
            @foreach($recentJobs as $j)
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm space-y-2 hover:shadow-md transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900">Lowongan Job Kampanye Aktif</h3>
                                <span class="text-[10px] text-gray-400">{{ $j->created_at ? $j->created_at->diffForHumans() : 'Kemarin' }}</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1">
                                Job <strong>{{ $j->title }}</strong> diterbitkan untuk platform {{ ucfirst($j->platform ?? 'Instagram') }} dengan kompensasi Rp {{ number_format($j->compensation, 0, ',', '.') }}.
                            </p>
                            <a href="{{ route('admin.jobs.index') }}" class="inline-block text-xs font-bold text-[#8B1F33] hover:underline mt-2">
                                Kelola Job &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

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

        <a href="{{ route('admin.jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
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
