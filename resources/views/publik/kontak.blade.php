@extends('layouts.app')

@section('title', 'Kontak & Kritik Saran')
@section('meta-description', 'Hubungi pengurus HIMA Kebidanan UPTT atau sampaikan aspirasi, kritik, dan saran konstruktif untuk kemajuan organisasi.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block" data-aos="fade-down">Ruang Aspirasi</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Kontak & Kritik Saran</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Aspirasi, kritik, saran, maupun pertanyaan Anda sangat berharga bagi peningkatan kinerja Kabinet Vibidan.
        </p>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#FFF8F0"/>
    </svg>
</div>

<section class="py-16 bg-cream">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Info Kontak (5 cols) -->
            <div class="lg:col-span-5 space-y-6" data-aos="fade-right">
                <div>
                    <span class="badge-navy text-xs uppercase tracking-wider font-semibold mb-2">Sekretariat Resmi</span>
                    <h2 class="text-2xl font-extrabold text-navy">Hubungi Pengurus</h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                        Silakan hubungi saluran komunikasi resmi HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai di bawah ini.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="card p-5 bg-white flex items-start gap-3.5 border border-cream-200">
                        <div class="w-10 h-10 rounded-xl bg-navy/10 text-navy flex items-center justify-center flex-shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs uppercase tracking-wider text-navy mb-1">Alamat Sekretariat</h4>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $profil->alamat_sekretariat ?? 'Gedung FIK Lantai 2, UPTT Bangkinang' }}</p>
                        </div>
                    </div>

                    @if($profil->instagram)
                        <div class="card p-5 bg-white flex items-start gap-3.5 border border-cream-200">
                            <div class="w-10 h-10 rounded-xl bg-pink/10 text-pink flex items-center justify-center flex-shrink-0">
                                <i data-lucide="instagram" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wider text-navy mb-1">Instagram Resmi</h4>
                                <a href="{{ $profil->instagram }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-pink hover:underline">
                                    @hima.kebidanan.uptt
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($profil->email)
                        <div class="card p-5 bg-white flex items-start gap-3.5 border border-cream-200">
                            <div class="w-10 h-10 rounded-xl bg-navy/10 text-navy flex items-center justify-center flex-shrink-0">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wider text-navy mb-1">Email Resmi</h4>
                                <a href="mailto:{{ $profil->email }}" class="text-xs text-gray-700 hover:text-navy">
                                    {{ $profil->email }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($profil->whatsapp)
                        <div class="card p-5 bg-white flex items-start gap-3.5 border border-cream-200">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wider text-navy mb-1">WhatsApp Pengurus</h4>
                                <a href="https://wa.me/{{ $profil->whatsapp }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-emerald-600 hover:underline">
                                    +{{ $profil->whatsapp }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Formulir Kritik & Saran (7 cols) -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="card p-8 bg-white border border-gray-100 shadow-xl">
                    <h3 class="text-xl font-bold text-navy mb-2">Formulir Kritik & Saran</h3>
                    <p class="text-xs text-gray-500 mb-6 leading-relaxed">
                        Anda dapat mengirimkan kritik, saran, atau pertanyaan secara terbuka maupun <strong>anonim</strong> (tanpa mengisi nama).
                    </p>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('kontak.kirim') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Honeypot anti-bot -->
                        <div class="hidden" aria-hidden="true">
                            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama" class="form-label">Nama Anda (Opsional)</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                       placeholder="Kosongkan jika ingin Anonim"
                                       class="form-input text-xs">
                            </div>

                            <div>
                                <label for="email" class="form-label">Email Anda (Opsional)</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       placeholder="Untuk balasan pesan"
                                       class="form-input text-xs">
                            </div>
                        </div>

                        <div>
                            <label for="kategori" class="form-label">Kategori Pesan <span class="text-pink">*</span></label>
                            <select id="kategori" name="kategori" required class="form-input text-xs">
                                <option value="Saran" {{ old('kategori') === 'Saran' ? 'selected' : '' }}>Saran</option>
                                <option value="Kritik" {{ old('kategori') === 'Kritik' ? 'selected' : '' }}>Kritik</option>
                                <option value="Pertanyaan" {{ old('kategori') === 'Pertanyaan' ? 'selected' : '' }}>Pertanyaan</option>
                            </select>
                        </div>

                        <div>
                            <label for="pesan" class="form-label">Isi Pesan <span class="text-pink">*</span></label>
                            <textarea id="pesan" name="pesan" rows="5" required
                                      placeholder="Tuliskan aspirasi, kritik membangun, atau pertanyaan Anda..."
                                      class="form-input text-xs">{{ old('pesan') }}</textarea>
                            <p class="text-[11px] text-gray-400 mt-1">Maksimal 2000 karakter.</p>
                        </div>

                        <button type="submit" class="btn-navy w-full justify-center py-3 text-sm font-semibold shadow-md">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Pesan Sekarang</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

