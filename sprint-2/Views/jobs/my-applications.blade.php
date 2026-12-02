@extends('layouts.app')
@section('title', 'Status Job Saya - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Mobile Top Sticky Bar -->
    <div class="md:hidden bg-white/90 backdrop-blur-md px-5 pt-8 pb-3 border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-md mx-auto space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] transition-colors">
                        <i class="fas fa-arrow-left text-xs"></i>
                    </a>
                    <h1 class="font-serif text-lg font-bold text-gray-900">Status Job Saya</h1>
                </div>
                <span class="text-xs font-semibold text-gray-500">
                    {{ $applications->count() }} Pendaftaran
                </span>
            </div>

            <!-- Filter Tabs Mobile -->
            <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-1 -mx-5 px-5">
                <button onclick="filterStatus('all')" id="tab-all"
                        class="tab-btn flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#8B1F33] text-white transition-all shadow-sm">
                    Semua ({{ $applications->count() }})
                </button>
                <button onclick="filterStatus('pending')" id="tab-pending"
                        class="tab-btn flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200 transition-all hover:bg-gray-50">
                    Menunggu ({{ $applications->where('status', 'pending')->count() }})
                </button>
                <button onclick="filterStatus('accepted')" id="tab-accepted"
                        class="tab-btn flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200 transition-all hover:bg-gray-50">
                    Diterima ({{ $applications->where('status', 'accepted')->count() }})
                </button>
                <button onclick="filterStatus('rejected')" id="tab-rejected"
                        class="tab-btn flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-white text-gray-600 border border-gray-200 transition-all hover:bg-gray-50">
                    Ditolak ({{ $applications->where('status', 'rejected')->count() }})
                </button>
            </div>
        </div>
    </div>

    <!-- Desktop Header -->
    <div class="hidden md:block max-w-7xl mx-auto px-8 pt-8 pb-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#8B1F33] transition-colors">Creator Portal</a>
                    <i class="fas fa-chevron-right text-[9px] text-gray-400"></i>
                    <span class="text-gray-800 font-semibold">Riwayat Lamaran Job</span>
                </nav>
                <h1 class="font-serif text-2xl font-bold text-gray-900">
                    Status Lamaran Kampanye ({{ $applications->count() }})
                </h1>
            </div>

            <!-- Filter Tabs Desktop -->
            <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-gray-200 shadow-xs">
                <button onclick="filterStatus('all')" id="dtab-all"
                        class="dtab-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#8B1F33] text-white transition-all shadow-xs">
                    Semua ({{ $applications->count() }})
                </button>
                <button onclick="filterStatus('pending')" id="dtab-pending"
                        class="dtab-btn px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
                    Menunggu ({{ $applications->where('status', 'pending')->count() }})
                </button>
                <button onclick="filterStatus('accepted')" id="dtab-accepted"
                        class="dtab-btn px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
                    Diterima ({{ $applications->where('status', 'accepted')->count() }})
                </button>
                <button onclick="filterStatus('rejected')" id="dtab-rejected"
                        class="dtab-btn px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
                    Ditolak ({{ $applications->where('status', 'rejected')->count() }})
                </button>
            </div>
        </div>
    </div>

    <!-- Application Items Container (Responsive Grid) -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="applicationsGrid">
            @forelse($applications as $app)
                <div class="app-card bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between space-y-4 transition-all hover:shadow-md"
                     data-status="{{ $app->status }}">

                    <div>
                        <!-- Header: Campaign Title & Badge -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <span class="text-[10px] font-bold text-[#8B1F33] uppercase tracking-wider">
                                    {{ $app->job->brand->brandProfile->company_name ?? $app->job->brand->name ?? 'Brand Partner' }}
                                </span>
                                <h3 class="font-serif font-bold text-gray-900 text-base leading-snug mt-0.5 line-clamp-1">
                                    {{ $app->job->title ?? 'Judul Kampanye' }}
                                </h3>
                                <p class="text-[11px] text-gray-400 mt-0.5">
                                    Diajukan {{ $app->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <!-- Status Pill -->
                            <div>
                                @if($app->status === 'accepted')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full whitespace-nowrap">
                                        <i class="fas fa-check-circle text-[10px]"></i> Diterima
                                    </span>
                                @elseif($app->status === 'rejected')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-600 bg-red-50 border border-red-200 px-3 py-1 rounded-full whitespace-nowrap">
                                        <i class="fas fa-times-circle text-[10px]"></i> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full whitespace-nowrap">
                                        <i class="fas fa-hourglass-half text-[10px]"></i> Menunggu
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Step Tracker Progress Visual -->
                        <div class="bg-[#FAF5F0] rounded-2xl p-4 border border-gray-100 mb-3">
                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-3">Progres Lamaran</p>
                            <div class="flex items-center justify-between relative">
                                <!-- Progress Line -->
                                <div class="absolute left-3 right-3 top-2.5 h-0.5 bg-gray-200 z-0"></div>
                                @php
                                    $step = ($app->status === 'accepted') ? 3 : (($app->status === 'rejected') ? 2 : 1);
                                @endphp
                                <div class="absolute left-3 top-2.5 h-0.5 bg-[#8B1F33] z-0 transition-all"
                                     style="width: {{ $step === 3 ? '100%' : ($step === 2 ? '50%' : '15%') }};"></div>

                                <!-- Step 1: Dikirim -->
                                <div class="flex flex-col items-center gap-1 relative z-10">
                                    <div class="w-6 h-6 rounded-full bg-[#8B1F33] text-white text-[10px] flex items-center justify-center font-bold">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="text-[10px] font-semibold text-gray-800">Terkirim</span>
                                </div>

                                <!-- Step 2: Direview -->
                                <div class="flex flex-col items-center gap-1 relative z-10">
                                    <div class="w-6 h-6 rounded-full {{ $step >= 2 ? 'bg-[#8B1F33] text-white' : 'bg-white border-2 border-gray-300 text-gray-400' }} text-[10px] flex items-center justify-center font-bold">
                                        @if($step >= 2) <i class="fas fa-check"></i> @else 2 @endif
                                    </div>
                                    <span class="text-[10px] font-semibold {{ $step >= 2 ? 'text-gray-800' : 'text-gray-400' }}">Review</span>
                                </div>

                                <!-- Step 3: Hasil (Diterima / Selesai) -->
                                <div class="flex flex-col items-center gap-1 relative z-10">
                                    <div class="w-6 h-6 rounded-full {{ $app->status === 'accepted' ? 'bg-emerald-500 text-white' : ($app->status === 'rejected' ? 'bg-red-500 text-white' : 'bg-white border-2 border-gray-300 text-gray-400') }} text-[10px] flex items-center justify-center font-bold">
                                        @if($app->status === 'accepted')
                                            <i class="fas fa-check"></i>
                                        @elseif($app->status === 'rejected')
                                            <i class="fas fa-times"></i>
                                        @else
                                            3
                                        @endif
                                    </div>
                                    <span class="text-[10px] font-semibold {{ $step === 3 ? 'text-gray-800' : 'text-gray-400' }}">
                                        {{ $app->status === 'accepted' ? 'Diterima' : ($app->status === 'rejected' ? 'Selesai' : 'Keputusan') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: Kompensasi & Detail Link -->
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-semibold">Estimasi Kompensasi</p>
                            <p class="font-serif text-sm font-bold text-gray-900">
                                Rp {{ number_format($app->job->compensation ?? 0, 0, ',', '.') }}
                            </p>
                        </div>

                        @if($app->job)
                            <a href="{{ route('jobs.show', $app->job->id) }}"
                               class="text-xs font-semibold text-[#8B1F33] hover:underline flex items-center gap-1 bg-[#8B1F33]/5 px-3 py-1.5 rounded-xl hover:bg-[#8B1F33]/10 transition-colors">
                                Detail Job <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        @endif
                    </div>

                </div>
            @empty
                <div class="md:col-span-3 bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
                    <div class="w-16 h-16 bg-[#8B1F33]/10 text-[#8B1F33] rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-clipboard-list text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 text-base">Belum ada lamaran job</h4>
                    <p class="text-xs text-gray-500 mt-1">Kamu belum melamar job apapun. Mulai jelajahi dan lamar job sekarang!</p>
                    <a href="{{ route('jobs.index') }}"
                       class="inline-block mt-4 bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-semibold px-6 py-2.5 rounded-full transition-colors shadow-sm">
                        Cari Job Baru
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Mobile Bottom Navigation Bar (Hidden on Desktop) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 z-50">
    <div class="max-w-md mx-auto flex justify-around items-center py-2.5 px-3">
        <!-- Beranda -->
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-home text-sm"></i>
            </div>
            <span class="text-[10px]">Beranda</span>
        </a>

        <!-- Pekerjaan -->
        <a href="{{ route('jobs.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Pekerjaan</span>
        </a>

        <!-- Status Job (Active) -->
        <a href="{{ route('applications.index') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
                <i class="fas fa-clipboard-check text-sm"></i>
            </div>
            <span class="text-[10px]">Status Job</span>
        </a>

        <!-- Profil -->
        <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33] transition-colors">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-sm"></i>
            </div>
            <span class="text-[10px]">Profil</span>
        </a>
    </div>
</nav>

<script>
function filterStatus(status) {
    // Update mobile buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-[#8B1F33]', 'text-white', 'shadow-sm');
        btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
    });
    var activeTab = document.getElementById('tab-' + status);
    if (activeTab) {
        activeTab.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        activeTab.classList.add('bg-[#8B1F33]', 'text-white', 'shadow-sm');
    }

    // Update desktop buttons
    document.querySelectorAll('.dtab-btn').forEach(btn => {
        btn.classList.remove('bg-[#8B1F33]', 'text-white', 'shadow-xs');
        btn.classList.add('text-gray-600');
    });
    var activeDTab = document.getElementById('dtab-' + status);
    if (activeDTab) {
        activeDTab.classList.remove('text-gray-600');
        activeDTab.classList.add('bg-[#8B1F33]', 'text-white', 'shadow-xs');
    }

    // Filter cards
    var cards = document.querySelectorAll('.app-card');
    cards.forEach(card => {
        if (status === 'all' || card.getAttribute('data-status') === status) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
