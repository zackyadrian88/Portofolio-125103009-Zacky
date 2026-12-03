@extends('layouts.app')

@section('title', 'Proyek')

@section('content')
    <section id="proyek" aria-labelledby="judul-proyek">
        <h1 id="judul-proyek" class="mb-4">Proyek</h1>

        <div class="row g-4">
            @if (!empty($list_portofolio))
                @foreach ($list_portofolio as $p)
                    <div class="col-12">
                        <article class="card">
                            <div class="card-body">
                                <h3>{{ $p['judul'] }}</h3>
                                @if (!empty($p['tahun']) || !empty($p['kategori']))
                                    <p class="meta">
                                        {{ $p['tahun'] }}
                                        @if (!empty($p['tahun']) && !empty($p['kategori']))
                                            &middot;
                                        @endif
                                        {{ $p['kategori'] }}
                                    </p>
                                @endif
                                <p>{{ $p['deskripsi'] }}</p>

                                <div class="d-flex flex-wrap gap-3 mt-3">
                                    @if (!empty($p['link_demo']))
                                        <a href="{{ $p['link_demo'] }}" target="_blank" rel="noopener">
                                            Lihat Demo / Website
                                        </a>
                                    @endif

                                    @if (!empty($p['link_github']))
                                        <a href="{{ $p['link_github'] }}" target="_blank" rel="noopener">
                                            Lihat Repository GitHub
                                        </a>
                                    @endif

                                    @if (!empty($p['link_detail']) && empty($p['link_demo']) && empty($p['link_github']))
                                        <a href="{{ $p['link_detail'] }}" target="_blank" rel="noopener">
                                            Lihat Detail
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <p class="text-muted">Belum ada data proyek portofolio.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="keterampilan" aria-labelledby="judul-keterampilan">
        <h2 id="judul-keterampilan">Daftar Keterampilan</h2>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Keterampilan (Tech Stack)</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($list_skill))
                        @foreach ($list_skill as $skill)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $skill['kategori'] }}</td>
                                <td>{{ $skill['nama_skill'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada data keterampilan.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
@endsection
