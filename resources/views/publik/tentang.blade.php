@extends('layouts.app')

@section('title', 'Tentang HIMA Kebidanan')
@section('meta-description', 'Profil, Visi, Misi, Tujuan, dan Struktur Organisasi HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai Kabinet Vibidan.')

@section('content')

<!-- Header Banner -->
<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3" data-aos="fade-down">Profil Resmi</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Tentang HIMA Kebidanan</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base font-normal leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Mengenal lebih dekat visi, misi, dan susunan pengurus Kabinet Vibidan Universitas Pahlawan Tuanku Tambusai.
        </p>
    </div>
</div>

<!-- Wave Separator -->
<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#FFF8F0"/>
    </svg>
</div>

<!-- Profil & Tagline Section -->
<section class="py-16 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 text-center" data-aos="zoom-in">
                <div class="inline-flex items-center justify-center p-8 bg-white rounded-3xl shadow-xl border border-cream-200 gap-4">
                    @if($profil->logo_url)
                        <img src="{{ $profil->logo_url }}" alt="Logo HIMA" class="h-28 w-28 object-contain drop-shadow">
                    @endif
                    @if($profil->logo_kabinet_url)
                        <img src="{{ $profil->logo_kabinet_url }}" alt="Logo Kabinet" class="h-28 w-28 object-contain drop-shadow">
                    @endif
                    @if(!$profil->logo_url && !$profil->logo_kabinet_url)
                        <div class="h-24 w-24 rounded-2xl bg-gradient-to-br from-navy to-pink text-white flex items-center justify-center font-extrabold text-3xl">
                            {{ substr($profil->nama_organisasi ?? 'HIMA', 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="mt-4">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">{{ $profil->nama_kabinet }}</p>
                    <p class="text-lg font-extrabold text-pink mt-1 italic">"{{ $profil->tagline }}"</p>
                </div>
            </div>

            <div class="lg:col-span-7" data-aos="fade-left">
                <span class="badge-navy text-xs uppercase tracking-wider font-semibold mb-2">Selayang Pandang</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mb-4">{{ $profil->nama_organisasi }}</h2>
                <div class="prose prose-sm text-gray-700 leading-relaxed space-y-3">
                    <p>{{ $profil->profil ?? 'Profil organisasi belum diisi oleh admin.' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi, Misi & Tujuan -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">

            <!-- Visi -->
            <div class="card p-8 bg-gradient-to-br from-navy to-navy-900 text-white" data-aos="fade-up">
                <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-pink mb-6">
                    <i data-lucide="compass" class="w-6 h-6"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-white">Visi Organisasi</h3>
                <p class="text-sm text-white/85 leading-relaxed">
                    {{ $profil->visi }}
                </p>
            </div>

            <!-- Tujuan -->
            <div class="card p-8 bg-cream border border-cream-200" data-aos="fade-up" data-aos-delay="150">
                <div class="w-12 h-12 rounded-2xl bg-pink/10 flex items-center justify-center text-pink mb-6">
                    <i data-lucide="target" class="w-6 h-6"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-navy">Tujuan Pokok</h3>
                <div class="text-xs sm:text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $profil->tujuan }}
                </div>
            </div>

        </div>

        <!-- Misi 6 Poin -->
        <div class="card p-8 sm:p-10 border border-gray-100 shadow-md" data-aos="fade-up">
            <div class="max-w-2xl mx-auto text-center mb-8">
                <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-2">Pilar Aksi</span>
                <h3 class="text-2xl font-extrabold text-navy">Misi {{ $profil->nama_kabinet }}</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if(is_array($profil->misi) && count(array_filter($profil->misi)) > 0)
                    @foreach($profil->misi as $index => $misiItem)
                        @if(!empty($misiItem))
                            <div class="p-5 rounded-2xl bg-slate-50 border border-gray-100 hover:border-pink/40 hover:bg-cream/40 transition-all">
                                <span class="inline-block w-7 h-7 rounded-full bg-navy text-white text-xs font-bold leading-7 text-center mb-3">
                                    {{ $index + 1 }}
                                </span>
                                <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                                    {{ $misiItem }}
                                </p>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="col-span-full py-8 text-center text-gray-400 text-xs">Misi organisasi akan segera diperbarui oleh admin.</div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- STRUKTUR ORGANISASI PER BIDANG -->
<section class="py-16 bg-cream/50 border-t border-cream-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
            <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-2">Pengurus</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Struktur Organisasi {{ $profil->nama_organisasi }}</h2>
            <p class="text-gray-500 text-xs sm:text-sm mt-2">Dikelola oleh mahasiswi-mahasiswi berdedikasi lintas divisi dan angkatan.</p>
        </div>

        @if($profil->foto_struktur_url)
            <div class="mb-12 text-center" data-aos="zoom-in">
                <div class="card p-4 inline-block bg-white shadow-md border border-gray-100 max-w-4xl mx-auto">
                    <img src="{{ $profil->foto_struktur_url }}" alt="Bagan Struktur Organisasi" class="rounded-xl w-full max-h-[500px] object-contain">
                    <p class="text-xs text-gray-400 mt-2">Bagan / Foto Struktur Resmi Kepengurusan</p>
                </div>
            </div>
        @endif

        @php
            $daftarBidang = [
                'Pengurus Inti' => 'Badan Pengurus Harian (BPH)',
                'Kominfo'       => 'Divisi Komunikasi & Informasi (Kominfo)',
                'SosMas'        => 'Divisi Sosial & Pengabdian Masyarakat (SosMas)',
                'MinBa'         => 'Divisi Minat & Bakat (MinBa)',
            ];
            $hasPengurus = false;
            foreach ($daftarBidang as $kodeBidang => $namaLengkapBidang) {
                if (isset($pengurusPerBidang[$kodeBidang]) && $pengurusPerBidang[$kodeBidang]->count() > 0) {
                    $hasPengurus = true;
                    break;
                }
            }
        @endphp

        @if(!$hasPengurus)
            <div class="card p-12 bg-white text-center text-gray-400 max-w-md mx-auto border border-cream-200">
                <div class="w-14 h-14 mx-auto mb-3 bg-cream-200 text-navy rounded-2xl flex items-center justify-center">
                    <i data-lucide="users" class="w-7 h-7 text-pink"></i>
                </div>
                <h4 class="font-bold text-navy text-sm mb-1">Belum Ada Data Pengurus</h4>
                <p class="text-xs text-gray-500 leading-relaxed">Admin belum menambahkan daftar pengurus. Data dapat ditambahkan melalui panel admin.</p>
            </div>
        @endif

        @foreach($daftarBidang as $kodeBidang => $namaLengkapBidang)
            @if(isset($pengurusPerBidang[$kodeBidang]))
                <div class="mb-14" data-aos="fade-up">
                    <div class="flex items-center gap-3 mb-6 pb-2 border-b border-navy/10">
                        <div class="w-2.5 h-6 bg-pink rounded-full"></div>
                        <h3 class="text-lg font-bold text-navy">{{ $namaLengkapBidang }}</h3>
                        <span class="badge-cream text-[11px] ml-auto font-semibold">{{ $pengurusPerBidang[$kodeBidang]->count() }} Orang</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
                        @foreach($pengurusPerBidang[$kodeBidang] as $p)
                            <div class="card p-5 bg-white text-center flex flex-col items-center justify-between group hover:-translate-y-1.5 transition-all">
                                <div class="w-full flex flex-col items-center">
                                    <!-- Foto / Avatar Inisial -->
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden mb-3 border-2 border-pink/30 p-1 group-hover:border-pink transition-colors">
                                        @if($p->foto_url)
                                            <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="w-full h-full object-cover rounded-full">
                                        @else
                                            <div class="w-full h-full rounded-full bg-gradient-to-br from-navy to-navy-800 text-white font-bold text-lg sm:text-xl flex items-center justify-center">
                                                {{ $p->inisial }}
                                            </div>
                                        @endif
                                    </div>

                                    <h4 class="font-bold text-navy text-xs sm:text-sm line-clamp-2 mb-1 group-hover:text-pink transition-colors">{{ $p->nama }}</h4>
                                    <p class="text-[11px] font-semibold text-pink mb-1">{{ $p->jabatan }}</p>
                                </div>

                                <div class="mt-2 pt-2 border-t border-gray-100 w-full text-[10px] text-gray-400">
                                    <p>NIM: {{ $p->nim ?? 'Menunggu konfirmasi' }}</p>
                                    @if($p->semester)
                                        <p class="font-medium text-gray-500">Semester {{ $p->semester }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>

@endsection

