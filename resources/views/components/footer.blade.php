@php
    $profilHima = \App\Models\ProfilHima::getInstance();
@endphp

<!-- Wave separator to footer -->
<div class="wave-divider" style="background-color: transparent;">
    <svg viewBox="0 0 1440 70" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-12 md:h-16">
        <path d="M0,35 C360,70 1080,0 1440,35 L1440,70 L0,70 Z" fill="#1e2266"/>
    </svg>
</div>

<footer class="bg-navy text-white pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 mb-12">

            <!-- Identitas Organisasi -->
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    @if($profilHima->logo_url)
                        <img src="{{ $profilHima->logo_url }}" alt="Logo HIMA" class="h-12 w-12 object-contain bg-white/10 rounded-2xl p-1.5">
                    @endif
                    @if($profilHima->logo_kabinet_url)
                        <img src="{{ $profilHima->logo_kabinet_url }}" alt="Logo Kabinet" class="h-12 w-12 object-contain bg-white/10 rounded-2xl p-1.5">
                    @endif
                    @if(!$profilHima->logo_url && !$profilHima->logo_kabinet_url)
                        <div class="h-12 w-12 rounded-2xl bg-white/10 flex items-center justify-center font-bold text-pink text-lg">
                            {{ substr($profilHima->nama_organisasi ?? 'H', 0, 1) }}
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white tracking-wide">{{ $profilHima->nama_organisasi }}</h3>
                    <p class="text-pink font-semibold text-sm">{{ $profilHima->nama_kabinet }}</p>
                </div>
                <p class="text-white/70 text-sm leading-relaxed max-w-md">
                    "{{ $profilHima->tagline }}" &mdash; Menggantikan persebaran info terpisah menjadi satu pintu informasi resmi dan edukasi kebidanan.
                </p>
                @if($profilHima->instagram)
                    <div class="pt-2">
                        <a href="{{ $profilHima->instagram }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-pink text-white text-xs font-semibold transition-all duration-200">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                            <span>Ikuti di Instagram</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Tautan Navigasi Cepat -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-xs font-bold text-pink uppercase tracking-widest">Navigasi Utama</h4>
                <ul class="space-y-2 text-sm text-white/75">
                    <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang HIMA & Struktur</a></li>
                    <li><a href="{{ route('program-kerja.index') }}" class="hover:text-white transition-colors">Program Kerja</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-white transition-colors">Berita & Pengumuman</a></li>
                    <li><a href="{{ route('agenda.index') }}" class="hover:text-white transition-colors">Agenda Kegiatan</a></li>
                    <li><a href="{{ route('galeri.index') }}" class="hover:text-white transition-colors">Galeri Dokumentasi</a></li>
                    <li><a href="{{ route('edukasi.index') }}" class="hover:text-white transition-colors">Edukasi Kesehatan Ibu & Anak</a></li>
                </ul>
            </div>

            <!-- Kontak & Sekretariat -->
            <div class="lg:col-span-4 space-y-3">
                <h4 class="text-xs font-bold text-pink uppercase tracking-widest">Sekretariat & Hubungi</h4>
                <div class="space-y-2.5 text-xs text-white/75">
                    <p class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-pink flex-shrink-0 mt-0.5"></i>
                        <span>{{ $profilHima->alamat_sekretariat ?? 'Kampus Universitas Pahlawan Tuanku Tambusai, Bangkinang' }}</span>
                    </p>
                    @if($profilHima->email)
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-pink flex-shrink-0"></i>
                        <a href="mailto:{{ $profilHima->email }}" class="hover:text-white transition-colors">{{ $profilHima->email }}</a>
                    </p>
                    @endif
                    @if($profilHima->whatsapp)
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-pink flex-shrink-0"></i>
                        <a href="https://wa.me/{{ $profilHima->whatsapp }}" target="_blank" class="hover:text-white transition-colors">+{{ $profilHima->whatsapp }}</a>
                    </p>
                    @endif
                </div>

                <div class="pt-2">
                    <a href="{{ route('kontak.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-pink hover:text-white transition-colors">
                        <span>Kirim Kritik & Saran</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-white/50 gap-3">
            <p>&copy; {{ date('Y') }} {{ $profilHima->nama_organisasi }}. Hak Cipta Dilindungi.</p>
            <p class="flex items-center gap-1.5">
                <span>Dikelola oleh Divisi Kominfo</span>
                <span class="text-pink">&bull;</span>
                <span>{{ $profilHima->nama_kabinet }}</span>
            </p>
        </div>
    </div>
</footer>

