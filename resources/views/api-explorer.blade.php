@extends('layouts.app')

@section('title', 'API Explorer')

@section('content')
    <section id="api-explorer" aria-labelledby="judul-api-explorer">
        <h1 id="judul-api-explorer" class="mb-3">API Explorer</h1>
        <p class="lede mb-4">
            Antarmuka pengujian REST API Portofolio &amp; integrasi API pihak ketiga (Pertemuan 12).
        </p>

        <article class="card mb-4">
            <div class="card-body">
                <h3>1. Status API Pihak Ketiga</h3>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Layanan</th>
                                <th scope="col">Endpoint</th>
                                <th scope="col">Hasil / Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Open-Meteo Weather</td>
                                <td><code>api.open-meteo.com/v1/forecast</code></td>
                                <td>
                                    @if (!empty($cuaca))
                                        <span class="api-status-badge api-status-ok">ONLINE</span>
                                        {{ $cuaca['lokasi'] }}: {{ $cuaca['temperature'] }} {{ $cuaca['unit_temp'] }}
                                    @else
                                        <span class="api-status-badge">FALLBACK</span>
                                        Mode cadangan (API offline)
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>API Wilayah Indonesia</td>
                                <td><code>GET /contact/kota/{id}</code></td>
                                <td>
                                    <span class="api-status-badge api-status-ok">READY</span>
                                    Provinsi &amp; Kota di <a href="{{ route('contact') }}">halaman Kontak</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </article>

        <article class="card mb-4">
            <div class="card-body">
                <h3>2. Uji Endpoint REST API</h3>
                <p class="meta mb-3">
                    Pilih skenario uji cepat di bawah atau masukkan method, URL, dan payload JSON secara manual.
                </p>

                <div class="d-flex flex-wrap gap-2 mb-4" id="apiPresets">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="list">GET List (200)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="search">GET ?search=Photomatics (200)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="show">GET /1 (200)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="notfound">GET /9999 (404)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="create">POST Valid (201)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="invalid">POST Invalid (422)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="update">PUT Update (200)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="delete">DELETE (204)</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="skills">GET /api/skills?search=Laravel</button>
                </div>

                <form id="apiTesterForm" class="mb-4">
                    <div class="row g-2 mb-3">
                        <div class="col-sm-3">
                            <label for="apiMethod" class="form-label">Method</label>
                            <select id="apiMethod" class="form-select">
                                <option value="GET">GET</option>
                                <option value="POST">POST</option>
                                <option value="PUT">PUT</option>
                                <option value="DELETE">DELETE</option>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <label for="apiUrl" class="form-label">Endpoint URL</label>
                            <input type="text" id="apiUrl" class="form-control" value="/api/portofolio" placeholder="/api/portofolio">
                        </div>
                    </div>

                    <div class="mb-3" id="apiPayloadGroup">
                        <label for="apiPayload" class="form-label">Request Body (JSON)</label>
                        <textarea id="apiPayload" rows="6" class="form-control font-monospace" style="font-size: 13px;">{
  "judul": "Sistem Monitoring API",
  "tahun": "2026",
  "kategori": "Backend Engineering",
  "deskripsi": "Layanan REST API Laravel dengan validasi dan resource JSON."
}</textarea>
                    </div>

                    <button type="submit" id="apiSendBtn" class="btn btn-primary">Kirim Request</button>
                </form>

                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="form-label mb-0">Response</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="apiStatusBadge" class="api-status-badge">Menunggu request</span>
                            <span id="apiDuration" class="meta mb-0"></span>
                        </div>
                    </div>
                    <pre id="apiResponseBody" class="api-code-block mb-0">Klik "Kirim Request" atau pilih salah satu skenario uji di atas.</pre>
                </div>
            </div>
        </article>

        <article class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h3 class="mb-0">3. Data Portofolio Live (<code>/api/portofolio</code>)</h3>
                    <button type="button" id="refreshLiveBtn" class="btn btn-outline-secondary btn-sm">Muat Ulang</button>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Tahun</th>
                                <th scope="col">Kategori</th>
                            </tr>
                        </thead>
                        <tbody id="livePortofolioBody">
                            @forelse ($list_portofolio as $item)
                                <tr>
                                    <td>{{ $item['id'] }}</td>
                                    <td>{{ $item['judul'] }}</td>
                                    <td>{{ $item['tahun'] }}</td>
                                    <td>{{ $item['kategori'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data portofolio.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </article>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('api-explorer.js') }}"></script>
@endsection
