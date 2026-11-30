@extends('layouts.app')
@section('title', 'Daftar Job - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Mobile Sticky Header (Hidden on Desktop) -->
    <div class="md:hidden bg-white/90 backdrop-blur-md px-5 pt-8 pb-3 border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-md mx-auto space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] transition-colors">
                        <i class="fas fa-arrow-left text-xs"></i>
                    </a>
                    <h1 class="font-serif text-lg font-bold text-gray-900">Daftar Job</h1>
                </div>
                <a href="{{ route('applications.index') }}" class="text-xs font-semibold text-[#8B1F33] bg-[#8B1F33]/10 px-3 py-1.5 rounded-full flex items-center gap-1.5">
                    <i class="fas fa-clipboard-list text-xs"></i> Status Job
                </a>
            </div>

            <!-- Search Bar Mobile -->
            <form action="{{ route('jobs.index') }}" method="GET" class="relative">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kampanye atau brand..."
                       class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
            </form>

            <!-- Category Filter Pills Mobile -->
            <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-1 -mx-5 px-5">
                <a href="{{ route('jobs.index', array_filter(['search' => request('search')])) }}"
                   class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all
                   {{ !$category_id ? 'bg-[#8B1F33] text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('jobs.index', array_filter(['category' => $cat->id, 'search' => request('search')])) }}"
                       class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all
                       {{ $category_id == $cat->id ? 'bg-[#8B1F33] text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-7xl on desktop -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Header & Filter Bar (Hidden on Mobile) -->
        <div class="hidden md:block bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                        <a href="{{ route('home') }}" class="hover:text-[#8B1F33]">Beranda</a>
                        <span>/</span>
                        <span class="text-gray-700 font-semibold">Lowongan Kampanye</span>
                    </div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">Eksplorasi Job & Penawaran Kerjasama</h1>
                    <p class="text-xs text-gray-500 mt-1">Daftar sekarang pada kampanye dari brand ternama dan raih kompensasi terbaik.</p>
                </div>

                <!-- Desktop Search Input -->
                <form action="{{ route('jobs.index') }}" method="GET" class="flex items-center gap-3">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="relative w-72">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari kampanye atau brand..."
                               class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </div>
                    <button type="submit" class="bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-bold px-4 py-2.5 rounded-2xl shadow-xs transition-colors">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Desktop Category Pills -->
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100 overflow-x-auto">
                <span class="text-xs font-bold text-gray-400 mr-2">Kategori:</span>
                <a href="{{ route('jobs.index', array_filter(['search' => request('search')])) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all
                   {{ !$category_id ? 'bg-[#8B1F33] text-white shadow-xs' : 'bg-[#FAF5F0] text-gray-600 hover:bg-gray-100' }}">
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('jobs.index', array_filter(['category' => $cat->id, 'search' => request('search')])) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all
                       {{ $category_id == $cat->id ? 'bg-[#8B1F33] text-white shadow-xs' : 'bg-[#FAF5F0] text-gray-600 hover:bg-gray-100' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        @if(request('search'))
            <div class="flex items-center justify-between text-xs text-gray-600 px-1">
                <span>Hasil pencarian: "<strong>{{ request('search') }}</strong>"</span>
                <a href="{{ route('jobs.index') }}" class="text-[#8B1F33] font-semibold hover:underline">Reset</a>
            </div>
        @endif

        <!-- Responsive Job Grid: 1 Kolom Mobile, 2 Kolom Tablet, 3 Kolom Desktop -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($jobs as $job)
                <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
                    <div>
                        <!-- Cover Image / Banner -->
                        <div class="h-40 bg-gradient-to-r from-stone-200 to-amber-100 relative overflow-hidden">
                            @if($job->image)
                                <img src="{{ asset('storage/'.$job->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="{{ $job->title }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#FAF5F0] to-[#F5E6E8]">
                                    <i class="fas fa-camera-retro text-3xl text-[#8B1F33]/20"></i>
                                </div>
                            @endif

                            <!-- Top Floating Tags -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="bg-black/60 backdrop-blur-md text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                    {{ $job->category->name ?? 'General' }}
                                </span>
                                @if($job->platform)
                                    <span class="bg-white/90 backdrop-blur-md text-gray-800 text-[10px] font-semibold px-2 py-1 rounded-full">
                                        <i class="fab fa-{{ strtolower($job->platform) === 'instagram' ? 'instagram text-pink-600' : (strtolower($job->platform) === 'tiktok' ? 'tiktok text-black' : 'youtube text-red-600') }}"></i> {{ $job->platform }}
                                    </span>
                                @endif
                            </div>

                            <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm text-gray-700 text-[11px] font-medium px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1">
                                <i class="far fa-clock text-[10px] text-[#8B1F33]"></i> {{ $job->days_left ?? 7 }} hari lagi
                            </div>
                        </div>

                        <!-- Info Body -->
                        <div class="p-5 space-y-2.5">
                            <p class="text-[11px] font-semibold text-[#8B1F33] uppercase tracking-wider">
                                {{ $job->brand->brandProfile->company_name ?? $job->brand->name ?? 'Brand Partner' }}
                            </p>
                            <h3 class="font-serif font-bold text-gray-900 text-base leading-snug line-clamp-2">
                                {{ $job->title }}
                            </h3>
                            <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                {{ $job->description }}
                            </p>
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-semibold">Kompensasi</p>
                                <p class="text-base font-bold text-gray-900 font-serif">
                                    Rp {{ number_format($job->compensation, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('jobs.show', $job->id) }}"
                               class="bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all shadow-xs flex items-center gap-1.5">
                                <span>Detail</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
                    <div class="w-16 h-16 bg-[#8B1F33]/10 text-[#8B1F33] rounded-full flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 text-base">Tidak ada lowongan job yang sesuai</h4>
                    <p class="text-xs text-gray-500 mt-1">Coba sesuaikan kata kunci pencarian atau pilih kategori lain.</p>
                    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 text-xs font-bold text-[#8B1F33] hover:underline">
                        Tampilkan Semua Job
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Bottom Navigation Bar (Visible ONLY on Mobile < md) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 z-50 auto-hide-nav">
    <div class="max-w-md mx-auto flex justify-around items-center py-2.5 px-3">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-home text-sm"></i>
            </div>
            <span class="text-[10px]">Beranda</span>
        </a>

        <a href="{{ route('jobs.index') }}" class="flex flex-col items-center gap-1 text-[#8B1F33] font-semibold">
            <div class="w-8 h-8 rounded-full bg-[#8B1F33]/10 flex items-center justify-center">
                <i class="fas fa-briefcase text-sm"></i>
            </div>
            <span class="text-[10px]">Pekerjaan</span>
        </a>

        <a href="{{ route('applications.index') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B1F33]">
            <div class="w-8 h-8 rounded-full flex items-center justify-center">
                <i class="fas fa-clipboard-check text-sm"></i>
            </div>
            <span class="text-[10px]">Status Job</span>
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
