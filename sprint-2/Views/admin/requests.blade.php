@extends('layouts.app')
@section('title', 'Permintaan Kerja Sama - Admin Siapamau')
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
                    <h1 class="font-serif text-lg font-bold text-gray-900">Permintaan Kerja Sama</h1>
                </div>
                <span class="text-xs font-semibold text-gray-500">
                    {{ $applications->where('status', 'pending')->count() }} Menunggu
                </span>
            </div>

            <!-- Tab Filter Status Mobile -->
            <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-1 -mx-5 px-5">
                <button onclick="filterReq('all')" id="rtab-all"
                        class="req-tab flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#8B1F33] text-white shadow-sm">
                    Semua ({{ $applications->count() }})
                </button>
                <button onclick="filterReq('pending')" id="rtab-pending"
                        class="req-tab flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200">
                    Menunggu ({{ $applications->where('status', 'pending')->count() }})
                </button>
                <button onclick="filterReq('accepted')" id="rtab-accepted"
                        class="req-tab flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200">
                    Disetujui ({{ $applications->where('status', 'accepted')->count() }})
                </button>
            </div>
        </div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-7xl on desktop -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Header (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div>
                <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#8B1F33]">Dashboard</a>
                    <span>/</span>
                    <span class="text-gray-700 font-semibold">Permintaan Kerja Sama</span>
                </div>
                <h1 class="font-serif text-2xl font-bold text-gray-900">Persetujuan & Verifikasi Kerja Sama</h1>
                <p class="text-xs text-gray-500 mt-1">Tinjau proposal kampanye yang diajukan antara pihak Brand Partner dan kreator KOL.</p>
            </div>

            <!-- Tab Filter Status Desktop -->
            <div class="flex items-center gap-2 bg-[#FAF5F0] p-1.5 rounded-2xl border border-gray-200/80">
                <button onclick="filterReq('all')" id="dtab-all"
                        class="req-dtab px-4 py-2 rounded-xl text-xs font-bold bg-[#8B1F33] text-white shadow-xs transition-all">
                    Semua ({{ $applications->count() }})
                </button>
                <button onclick="filterReq('pending')" id="dtab-pending"
                        class="req-dtab px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-[#8B1F33] transition-all">
                    Menunggu ({{ $applications->where('status', 'pending')->count() }})
                </button>
                <button onclick="filterReq('accepted')" id="dtab-accepted"
                        class="req-dtab px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-[#8B1F33] transition-all">
                    Disetujui ({{ $applications->where('status', 'accepted')->count() }})
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-xs">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Grid Permintaan: 1 Kolom Mobile, 2 Kolom Tablet, 3 Kolom Desktop -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
            @forelse($applications as $app)
                <div class="req-card bg-white rounded-3xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-4"
                     data-status="{{ $app->status }}">

                    <!-- Header Info -->
                    <div class="space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[10px] font-bold text-[#8B1F33] uppercase tracking-wider bg-[#8B1F33]/5 px-2.5 py-0.5 rounded-full border border-[#8B1F33]/10">
                                {{ $app->job->brand->brandProfile->company_name ?? $app->job->brand->name ?? 'Brand Partner' }}
                            </span>

                            <span class="text-[9px] font-bold px-2.5 py-1 rounded-full uppercase
                                {{ $app->status === 'accepted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($app->status === 'rejected' ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                {{ $app->status === 'accepted' ? 'Disetujui' : ($app->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                            </span>
                        </div>

                        <h3 class="font-serif font-bold text-gray-900 text-sm md:text-base leading-snug line-clamp-2">
                            {{ $app->job->title ?? 'Judul Kampanye' }}
                        </h3>

                        <p class="text-[11px] text-gray-400">
                            Diajukan: {{ $app->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <!-- Target KOL Box -->
                    <div class="bg-[#FAF5F0] rounded-2xl p-3 border border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-[#8B1F33]/10 text-[#8B1F33] flex items-center justify-center font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($app->kol->name ?? 'K', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-[9px] text-gray-400 uppercase font-semibold">Target KOL</p>
                                <p class="text-xs font-bold text-gray-900 truncate">{{ $app->kol->name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-[9px] text-gray-400 uppercase font-semibold">Kompensasi</p>
                            <p class="text-xs font-bold text-[#8B1F33] font-serif">
                                Rp {{ number_format($app->job->compensation ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Brief / Catatan -->
                    @if($app->message)
                        <div class="text-xs text-gray-600 bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase mb-1">Catatan Proposal:</p>
                            <p class="leading-relaxed line-clamp-3">{{ $app->message }}</p>
                        </div>
                    @endif

                    <!-- Aksi Keputusan Admin -->
                    @if($app->status === 'pending')
                        <div class="pt-3 border-t border-gray-100 flex gap-2">
                            <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit" class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white font-bold py-2 rounded-xl text-xs transition-colors shadow-xs flex items-center justify-center gap-1.5">
                                    <i class="fas fa-check text-[10px]"></i> Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="w-full bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 font-bold py-2 rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fas fa-times text-[10px]"></i> Tolak
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-12 text-center text-gray-400 border border-gray-100">
                    <i class="fas fa-handshake text-4xl mb-3 text-[#8B1F33]/20"></i>
                    <p class="text-sm font-medium text-gray-600">Belum ada permintaan kerja sama terdaftar.</p>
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

        <a href="{{ route('admin.jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Job</span>
        </a>

        <a href="{{ route('admin.requests.index') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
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

<script>
function filterReq(status) {
    // Update mobile tabs
    ['all', 'pending', 'accepted'].forEach(function(t) {
        var el = document.getElementById('rtab-' + t);
        if (el) {
            el.className = 'req-tab flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200';
        }
        var del = document.getElementById('dtab-' + t);
        if (del) {
            del.className = 'req-dtab px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-[#8B1F33] transition-all';
        }
    });

    var activeMobile = document.getElementById('rtab-' + status);
    if (activeMobile) {
        activeMobile.className = 'req-tab flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#8B1F33] text-white shadow-sm';
    }

    var activeDesktop = document.getElementById('dtab-' + status);
    if (activeDesktop) {
        activeDesktop.className = 'req-dtab px-4 py-2 rounded-xl text-xs font-bold bg-[#8B1F33] text-white shadow-xs transition-all';
    }

    var cards = document.querySelectorAll('.req-card');
    cards.forEach(function(c) {
        if (status === 'all' || c.getAttribute('data-status') === status) {
            c.style.display = '';
        } else {
            c.style.display = 'none';
        }
    });
}
</script>
@endsection
