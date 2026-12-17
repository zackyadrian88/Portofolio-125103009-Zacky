@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section id="beranda" aria-labelledby="judul-beranda">
        @if (!empty($cuaca))
            <div class="weather-banner mb-4" role="status" aria-live="polite">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        <strong>Cuaca {{ $cuaca['lokasi'] }} saat ini:</strong>
                        {{ $cuaca['temperature'] }} {{ $cuaca['unit_temp'] }}
                        @if ($cuaca['wind_speed'] !== null)
                            &middot; Angin {{ $cuaca['wind_speed'] }} {{ $cuaca['unit_wind'] }}
                        @endif
                    </span>
                    <span class="weather-source">Open-Meteo API</span>
                </div>
            </div>
        @else
            <div class="weather-banner weather-banner-offline mb-4" role="status">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><strong>Cuaca Jakarta:</strong> Data cuaca tidak tersedia saat ini (mode cadangan offline).</span>
                    <span class="weather-source">Open-Meteo API</span>
                </div>
            </div>
        @endif

        <h1 id="judul-beranda" class="mb-4">Halo, saya {{ $profil['nama'] }}.</h1>
        <p class="lede mb-4">{{ $profil['headline'] }}</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('portfolio') }}" class="btn btn-primary">Lihat Proyek</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Hubungi Saya</a>
        </div>
    </section>

    <section id="tentang" aria-labelledby="judul-tentang">
        <h2 id="judul-tentang">Tentang Saya</h2>
        <p>{{ $profil['deskripsi'] }}</p>
        <ul class="mb-0">
            <li>{{ $profil['status_ketersediaan'] }}</li>
            <li>GitHub: <a href="{{ $profil['github_url'] }}" target="_blank" rel="noopener">{{ str_replace('https://', '', $profil['github_url']) }}</a></li>
        </ul>
    </section>

    <section id="pendidikan" aria-labelledby="judul-pendidikan">
        <h2 id="judul-pendidikan">Pendidikan</h2>

        @if (!empty($list_pendidikan))
            @foreach ($list_pendidikan as $p)
                <article class="resume-item">
                    <h4>{{ $p['jenjang'] }}</h4>
                    <p class="meta">
                        {{ $p['periode'] }}
                        @if (!empty($p['status']))
                            &middot; {{ $p['status'] }}
                        @endif
                        @if (!empty($p['institusi']))
                            &middot; {{ $p['institusi'] }}
                        @endif
                    </p>
                    <p class="mb-0">{{ $p['deskripsi'] }}</p>
                </article>
            @endforeach
        @else
            <p class="text-muted">Belum ada data pendidikan.</p>
        @endif
    </section>

    <section id="pengalaman" aria-labelledby="judul-pengalaman">
        <h2 id="judul-pengalaman">Pengalaman Profesional</h2>

        @if (!empty($list_pengalaman))
            @foreach ($list_pengalaman as $peng)
                <article class="resume-item">
                    <h4>{{ $peng['jabatan'] }}</h4>
                    <p class="meta">
                        {{ $peng['tahun'] }}
                        @if (!empty($peng['institusi']))
                            &middot; {{ $peng['institusi'] }}
                        @endif
                    </p>
                    @php
                        $lines = array_filter(array_map('trim', explode("\n", $peng['deskripsi'])));
                    @endphp
                    @if (count($lines) > 1)
                        <ul>
                            @foreach ($lines as $line)
                                <li>{{ ltrim($line, '-* ') }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-0">{{ $peng['deskripsi'] }}</p>
                    @endif
                </article>
            @endforeach
        @else
            <p class="text-muted">Belum ada data pengalaman kerja.</p>
        @endif
    </section>
@endsection
