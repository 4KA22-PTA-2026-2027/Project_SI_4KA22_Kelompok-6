@extends('layouts.app')
@section('title', 'Tambah Job Baru - Admin Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Top Sticky Bar (Mobile Only) -->
    <div class="md:hidden bg-white/95 backdrop-blur-md px-5 py-3.5 border-b border-gray-100 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('admin.jobs.index') }}" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:text-[#8B1F33] transition-colors">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h1 class="font-serif text-sm font-bold text-gray-900">Tambah Job Baru</h1>
        <div class="w-9"></div>
    </div>

    <!-- Main Container: max-w-md on mobile, expands to max-w-3xl on desktop -->
    <div class="max-w-md md:max-w-2xl lg:max-w-3xl mx-auto px-5 md:px-8 pt-4 md:pt-8 space-y-6">

        <!-- Desktop Header (Hidden on Mobile) -->
        <div class="hidden md:flex items-center justify-between bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.jobs.index') }}" class="w-10 h-10 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-600 hover:text-[#8B1F33] hover:bg-[#8B1F33]/10 transition-colors">
                    <i class="fas fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-1">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#8B1F33]">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('admin.jobs.index') }}" class="hover:text-[#8B1F33]">Kelola Job</a>
                        <span>/</span>
                        <span class="text-gray-700 font-semibold">Tambah Baru</span>
                    </div>
                    <h1 class="font-serif text-2xl font-bold text-gray-900">Publikasikan Lowongan Kampanye Baru</h1>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl text-xs flex items-center gap-2 shadow-xs">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Job -->
        <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm">
            <form action="{{ route('admin.jobs.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Judul Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Judul Pekerjaan Kampanye</label>
                    <input type="text" name="title" required placeholder="Contoh: Luxury Skincare Product Campaign"
                           value="{{ old('title') }}"
                           class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl px-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                </div>

                <!-- 2 Kolom di Desktop: Kategori & Brand -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kategori Talenta</label>
                        <select name="talent_category_id" required
                                class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl px-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                            <option value="">Pilih Kategori...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('talent_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Brand Pemberi Kerja</label>
                        <select name="brand_id" required
                                class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl px-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                            <option value="">Pilih Brand...</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->id }}" {{ old('brand_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->brandProfile->company_name ?? $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 2 Kolom di Desktop: Platform & Batas Pendaftaran -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Platform Media Sosial</label>
                        <select name="platform" required
                                class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl px-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                            <option value="Instagram" {{ old('platform') == 'Instagram' ? 'selected' : '' }}>Instagram (Reels / Feed / Story)</option>
                            <option value="TikTok" {{ old('platform') == 'TikTok' ? 'selected' : '' }}>TikTok (Short Video)</option>
                            <option value="YouTube" {{ old('platform') == 'YouTube' ? 'selected' : '' }}>YouTube (Vlog / Review / Shorts)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Batas Pendaftaran (Deadline)</label>
                        <input type="date" name="deadline" value="{{ old('deadline', now()->addDays(21)->format('Y-m-d')) }}"
                               class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl px-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                    </div>
                </div>

                <!-- Kompensasi / Gaji -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Kompensasi / Gaji (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs md:text-sm font-bold text-gray-400">Rp</span>
                        <input type="number" name="compensation" required placeholder="Contoh: 2500000"
                               value="{{ old('compensation') }}"
                               class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl pl-12 pr-4 py-3 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">
                    </div>
                </div>

                <!-- Deskripsi Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi & Syarat Job</label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan ruang lingkup kampanye, tujuan promosi, dan deliverable konten yang diharapkan..."
                              class="w-full bg-[#FAF5F0] border border-gray-200 rounded-2xl p-4 text-xs md:text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33] transition-all">{{ old('description') }}</textarea>
                </div>

                <!-- Status Aktif Toggle -->
                <div class="flex items-center justify-between p-4 bg-[#FAF5F0] rounded-2xl border border-gray-100">
                    <div>
                        <p class="text-xs md:text-sm font-bold text-gray-800">Status Aktif</p>
                        <p class="text-[10px] md:text-xs text-gray-400">Job langsung dapat dilihat dan dilamar oleh para kreator KOL</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#8B1F33]"></div>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-3">
                    <button type="submit"
                            class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white text-xs md:text-sm font-bold py-3.5 rounded-2xl shadow-md transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i>
                        <span>Simpan & Publikasikan Job Kampanye</span>
                    </button>
                </div>
            </form>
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
