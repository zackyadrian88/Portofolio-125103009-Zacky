@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section id="kontak" aria-labelledby="judul-kontak">
        <h1 id="judul-kontak" class="mb-4">Kontak</h1>

        <div class="row g-4">
            <div class="col-12">
                <article class="card">
                    <div class="card-body">
                        <h3>Informasi Kontak</h3>
                        <ul class="list-unstyled mb-0">
                            @if (!empty($list_kontak))
                                @foreach ($list_kontak as $k)
                                    <li class="mb-2">
                                        <strong>{{ $k['label'] }}:</strong>
                                        @if (!empty($k['url']))
                                            <a href="{{ $k['url'] }}" target="_blank" rel="noopener">
                                                {{ $k['nilai'] }}
                                            </a>
                                        @else
                                            <span>{{ $k['nilai'] }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            @else
                                <li class="text-muted">Belum ada data kontak.</li>
                            @endif
                        </ul>

                        <button type="button" id="toggleDetailBtn" class="btn btn-outline-secondary btn-sm mt-3">
                            Lihat Jam Operasional
                        </button>
                        <div id="detailInfo" class="d-none mt-2 alert alert-light border">
                            <small>🕒 <strong>Jam Respons:</strong> Senin – Jumat, 09:00 - 18:00 WIB</small>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12">
                <article class="card">
                    <div class="card-body">
                        <h3>Kirim Pesan</h3>

                        @if (session('success'))
                            <div id="formAlert" class="alert alert-success" role="alert">{{ session('success') }}</div>
                        @else
                            <div id="formAlert" class="alert d-none" role="alert"></div>
                        @endif

                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Anda <span class="text-danger">*</span></label>
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama lengkap Anda">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Anda</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com">
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="provinsi" class="form-label">Provinsi (API Wilayah)</label>
                                    <select id="provinsi" name="provinsi" class="form-select">
                                        @if (!empty($provinsi))
                                            <option value="">Pilih provinsi</option>
                                            @foreach ($provinsi as $p)
                                                <option value="{{ $p['name'] }}" data-id="{{ $p['id'] }}">{{ $p['name'] }}</option>
                                            @endforeach
                                        @else
                                            <option value="">Daftar provinsi tidak tersedia (API offline)</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="kota" class="form-label">Kota / Kabupaten</label>
                                    <select id="kota" name="kota" class="form-select" disabled>
                                        <option value="">Pilih kota / kabupaten</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="pesan" class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea id="pesan" name="pesan" rows="5" class="form-control" placeholder="Tuliskan pesan Anda..."></textarea>
                            </div>

                            <button type="submit" id="submitBtn" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('script.js') }}"></script>
@endsection
