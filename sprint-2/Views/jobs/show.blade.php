@extends('layouts.app')
@section('title', $job->title . ' - Siapamau')
@section('content')
<div class="min-h-screen bg-[#FAF5F0] pb-28 md:pb-16">

    <!-- Mobile Top Sticky Bar -->
    <div class="md:hidden bg-white/90 backdrop-blur-md px-5 py-3.5 border-b border-gray-100 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('jobs.index') }}" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:text-[#8B1F33] transition-colors">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h1 class="font-serif text-sm font-bold text-gray-900 truncate max-w-[200px]">Detail Job</h1>
        <button onclick="shareJob()" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:text-[#8B1F33] transition-colors">
            <i class="fas fa-share-alt text-sm"></i>
        </button>
    </div>

    <!-- Desktop Header -->
    <div class="hidden md:block max-w-7xl mx-auto px-8 pt-8 pb-4">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                    <a href="{{ route('jobs.index') }}" class="hover:text-[#8B1F33] transition-colors">Daftar Lowongan Job</a>
                    <i class="fas fa-chevron-right text-[9px] text-gray-400"></i>
                    <span class="text-gray-800 font-semibold">{{ $job->title }}</span>
                </nav>
                <h1 class="font-serif text-2xl font-bold text-gray-900">
                    Detail Kampanye Kolaborasi
                </h1>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="shareJob()" class="text-xs font-semibold text-gray-600 bg-white hover:bg-gray-50 border border-gray-200 px-4 py-2.5 rounded-xl flex items-center gap-2 transition-all shadow-xs">
                    <i class="fas fa-share-alt text-xs"></i> Bagikan Job
                </button>
                <a href="{{ route('jobs.index') }}" class="text-xs font-semibold text-[#8B1F33] bg-[#8B1F33]/10 hover:bg-[#8B1F33]/20 px-4 py-2.5 rounded-xl flex items-center gap-2 transition-all">
                    <i class="fas fa-arrow-left text-xs"></i> Semua Job
                </a>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-md md:max-w-5xl lg:max-w-7xl mx-auto px-5 md:px-8 pt-4 md:pt-2">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 md:gap-6 items-start">

            <!-- Kolom Kiri: Image & Job Information (7 cols) -->
            <div class="lg:col-span-7 space-y-4">

                <!-- Hero Image Banner -->
                <div class="h-60 sm:h-72 md:h-80 bg-stone-200 rounded-3xl relative overflow-hidden shadow-sm border border-gray-100">
                    @if($job->image)
                        <img src="{{ asset('storage/'.$job->image) }}" class="w-full h-full object-cover" alt="{{ $job->title }}">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#FAF5F0] to-[#F5E6E8] text-[#8B1F33]/40">
                            <i class="fas fa-camera-retro text-5xl mb-2"></i>
                            <span class="text-sm font-semibold">Kampanye Eksklusif Siapamau</span>
                        </div>
                    @endif

                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="bg-black/60 backdrop-blur-md text-white text-[11px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                            {{ $job->category->name ?? 'General' }}
                        </span>
                        @if($job->platform)
                            <span class="bg-white/90 backdrop-blur-md text-gray-800 text-[11px] font-semibold px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-xs">
                                <i class="fab fa-{{ strtolower($job->platform) === 'instagram' ? 'instagram text-pink-600' : (strtolower($job->platform) === 'tiktok' ? 'tiktok text-black' : 'youtube text-red-600') }}"></i> {{ $job->platform }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Brand & Title Header Card -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-[#8B1F33]/10 flex items-center justify-center text-[#8B1F33] text-sm font-bold">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="text-xs font-bold text-[#8B1F33] uppercase tracking-wide">
                                {{ $job->brand->brandProfile->company_name ?? $job->brand->name ?? 'Brand Partner' }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-500 flex items-center gap-1.5 bg-[#FAF5F0] px-3 py-1 rounded-full border border-gray-100">
                            <i class="far fa-clock text-[#8B1F33]"></i> {{ $job->days_left ?? 7 }} hari lagi
                        </span>
                    </div>

                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-gray-900 leading-snug">
                        {{ $job->title }}
                    </h2>
                </div>

                <!-- Job Description Card -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-3">
                    <h3 class="font-serif text-base font-bold text-gray-900 pb-2 border-b border-gray-50">Deskripsi Pekerjaan</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $job->description }}
                    </p>
                </div>

                <!-- Requirements & Deliverables Card -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-3">
                    <h3 class="font-serif text-base font-bold text-gray-900 pb-2 border-b border-gray-50">Ketentuan & Deliverables</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-gray-600">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check-circle text-[#8B1F33] mt-1 text-xs"></i>
                            <span>Membuat konten autentik sesuai panduan brief resmi brand.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check-circle text-[#8B1F33] mt-1 text-xs"></i>
                            <span>Tag akun resmi brand dan gunakan tagar resmi kampanye.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check-circle text-[#8B1F33] mt-1 text-xs"></i>
                            <span>Insight analitik diserahkan paling lambat 3 hari setelah tayang.</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Kolom Kanan: Key Metrics & Apply Card (5 cols) -->
            <div class="lg:col-span-5 space-y-4">

                <!-- 2 Column Key Metrics Card (Kompensasi & Deadline) -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 grid grid-cols-2 gap-4">
                    <div class="border-r border-gray-100 pr-3">
                        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-1">Kompensasi</p>
                        <p class="font-serif text-xl font-bold text-gray-900">
                            Rp {{ number_format($job->compensation, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-[#8B1F33] font-medium mt-0.5">Per Konten Disetujui</p>
                    </div>
                    <div class="pl-3">
                        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-1">Batas Waktu</p>
                        <p class="font-serif text-xl font-bold text-gray-900">
                            {{ $job->deadline ? $job->deadline->format('d M Y') : 'Segera' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">Penutupan Pendaftaran</p>
                    </div>
                </div>

                <!-- Desktop Apply Card (Hidden on Mobile) -->
                <div class="hidden md:block bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-4">
                    <div>
                        <h3 class="font-serif text-base font-bold text-gray-900">Pendaftaran Kolaborasi</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Lamar kampanye ini untuk mulai berkolaborasi dengan pihak brand.
                        </p>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'kol')
                            @if($hasApplied)
                                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-xs space-y-2">
                                    <div class="flex items-center gap-2 font-bold">
                                        <i class="fas fa-check-circle text-emerald-600"></i> Anda Sudah Terdaftar
                                    </div>
                                    <p class="text-[11px] text-emerald-700 leading-relaxed">
                                        Pendaftaran Anda telah tercatat. Pantau status peninjauan melalui dashboard Anda.
                                    </p>
                                    <a href="{{ route('applications.index') }}"
                                       class="inline-block bg-[#8B1F33] hover:bg-[#701828] text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors shadow-xs mt-1">
                                        Lihat Status Job Saya
                                    </a>
                                </div>
                            @else
                                <button onclick="openApplyModal()"
                                        class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white py-3.5 rounded-2xl text-xs font-bold transition-all shadow-md flex items-center justify-center gap-2">
                                    <span>Daftar Sekarang</span>
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </button>
                                <p class="text-[11px] text-gray-400 text-center leading-relaxed">
                                    Pastikan media sosial dan portofolio Anda sudah lengkap sebelum melamar.
                                </p>
                            @endif
                        @else
                            <a href="{{ route('jobs.index') }}" class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-3.5 rounded-2xl text-xs font-bold transition-colors">
                                Kembali ke Daftar Job
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-[#8B1F33] hover:bg-[#701828] text-white py-3.5 rounded-2xl text-xs font-bold transition-colors shadow-md">
                            Masuk untuk Mendaftar Job
                        </a>
                    @endauth
                </div>

                <!-- Brand Card Summary -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-3">
                    <h3 class="font-serif text-sm font-bold text-gray-900 pb-2 border-b border-gray-50">Tentang Penyelenggara</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#8B1F33]/10 text-[#8B1F33] flex items-center justify-center text-lg font-bold">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">
                                {{ $job->brand->brandProfile->company_name ?? $job->brand->name ?? 'Brand Partner' }}
                            </h4>
                            <p class="text-xs text-emerald-600 font-semibold flex items-center gap-1 mt-0.5">
                                <i class="fas fa-shield-alt"></i> Mitra Terverifikasi Siapamau
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- Mobile Bottom Action Bar (Fixed, Hidden on Desktop) -->
<div class="md:hidden fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200/80 px-5 py-3.5 z-40">
    <div class="max-w-md mx-auto">
        @auth
            @if(auth()->user()->role === 'kol')
                @if($hasApplied)
                    <div class="flex items-center gap-2">
                        <button disabled class="flex-1 bg-emerald-50 border border-emerald-200 text-emerald-700 py-3 rounded-2xl text-xs font-bold flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i> Sudah Mendaftar
                        </button>
                        <a href="{{ route('applications.index') }}" class="bg-[#8B1F33] text-white py-3 px-4 rounded-2xl text-xs font-semibold hover:bg-[#701828]">
                            Lihat Status
                        </a>
                    </div>
                @else
                    <button onclick="openApplyModal()" class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white py-3.5 rounded-2xl text-xs font-bold transition-all shadow-md flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                @endif
            @else
                <a href="{{ route('jobs.index') }}" class="block w-full text-center bg-[#8B1F33] text-white py-3.5 rounded-2xl text-xs font-bold">
                    Kembali ke Daftar Job
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block w-full text-center bg-[#8B1F33] text-white py-3.5 rounded-2xl text-xs font-bold">
                Masuk untuk Mendaftar
            </a>
        @endauth
    </div>
</div>

<!-- ================= MODAL / FORM PENDAFTARAN JOB ================= -->
<div id="applyModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full max-w-lg rounded-t-3xl sm:rounded-3xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto transform transition-all">

        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
            <div>
                <h3 class="font-serif text-base font-bold text-gray-900">Form Pendaftaran Job</h3>
                <p class="text-[11px] text-gray-500">{{ $job->title }}</p>
            </div>
            <button onclick="closeApplyModal()" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <form action="{{ route('jobs.apply', $job->id) }}" method="POST" id="applyForm" class="space-y-4">
            @csrf

            <!-- Profil KOL (Auto) -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" value="{{ auth()->user()->name ?? '' }}" readonly
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-600 cursor-not-allowed">
            </div>

            <!-- Akun Media Sosial Utama -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Akun Media Sosial / Portofolio</label>
                <div class="relative">
                    <input type="text" name="social_account"
                           value="{{ auth()->user()->kolProfile->instagram ?? auth()->user()->kolProfile->tiktok ?? '' }}"
                           placeholder="Contoh: @username atau link profil"
                           class="w-full bg-white border border-gray-200 rounded-xl pl-9 pr-3.5 py-2.5 text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33]">
                    <i class="fas fa-at absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>
            </div>

            <!-- Penawaran / Pitch Catatan -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan / Ide Konten untuk Brand</label>
                <textarea name="message" rows="3" required
                          placeholder="Jelaskan secara singkat ide konsep kontenmu atau alasan mengapa brand harus memilihmu..."
                          class="w-full bg-white border border-gray-200 rounded-xl p-3 text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B1F33]/20 focus:border-[#8B1F33]"></textarea>
            </div>

            <!-- Checkbox Persetujuan -->
            <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                <input type="checkbox" required class="rounded text-[#8B1F33] focus:ring-[#8B1F33] mt-0.5">
                <span class="text-[11px] text-gray-600 leading-tight">
                    Saya menyetujui seluruh ketentuan brief kampanye dan siap menyelesaikan deliverable tepat waktu jika terpilih.
                </span>
            </label>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-[#8B1F33] hover:bg-[#701828] text-white font-bold py-3.5 rounded-2xl text-xs transition-colors shadow-md mt-2 flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane text-xs"></i>
                <span>Kirim Lamaran Sekarang</span>
            </button>
        </form>

    </div>
</div>

<!-- ================= SUCCESS POPUP (PENDAFTARAN TERKIRIM) ================= -->
@if(session('success'))
<div id="successModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-5">
    <div class="bg-white rounded-3xl p-6 text-center max-w-sm w-full shadow-2xl animate-fade-in space-y-4">
        <!-- Big Check Circle -->
        <div class="w-20 h-20 bg-[#8B1F33]/10 text-[#8B1F33] rounded-full flex items-center justify-center mx-auto ring-8 ring-[#8B1F33]/5">
            <i class="fas fa-check text-3xl"></i>
        </div>

        <div>
            <h3 class="font-serif text-lg font-bold text-gray-900">Pendaftaran Terkirim!</h3>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                Lamaran kamu untuk kampanye <strong>{{ $job->title }}</strong> berhasil dikirim. Tim brand akan segera meninjau profilmu.
            </p>
        </div>

        <div class="pt-2 space-y-2">
            <a href="{{ route('applications.index') }}"
               class="block w-full bg-[#8B1F33] hover:bg-[#701828] text-white py-3 rounded-2xl text-xs font-bold transition-colors shadow-sm">
                Lihat Status Job
            </a>
            <button onclick="document.getElementById('successModal').style.display='none'"
                    class="block w-full text-xs text-gray-500 hover:text-gray-800 py-2 font-medium">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif

<script>
function openApplyModal() {
    var modal = document.getElementById('applyModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeApplyModal() {
    var modal = document.getElementById('applyModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function shareJob() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $job->title }} - Siapamau Job',
            text: 'Lihat lowongan kampanye {{ $job->title }} di Siapamau Management!',
            url: window.location.href,
        }).catch(function(err){});
    } else {
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Tautan lowongan job berhasil disalin ke papan klip!');
        });
    }
}
</script>
@endsection
