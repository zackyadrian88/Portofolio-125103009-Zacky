document.addEventListener('DOMContentLoaded', function () {
    const methodEl = document.getElementById('apiMethod');
    const urlEl = document.getElementById('apiUrl');
    const payloadEl = document.getElementById('apiPayload');
    const payloadGroup = document.getElementById('apiPayloadGroup');
    const statusBadge = document.getElementById('apiStatusBadge');
    const durationEl = document.getElementById('apiDuration');
    const responseBody = document.getElementById('apiResponseBody');
    const sendBtn = document.getElementById('apiSendBtn');
    const form = document.getElementById('apiTesterForm');
    const liveBody = document.getElementById('livePortofolioBody');
    const refreshBtn = document.getElementById('refreshLiveBtn');

    if (!form) {
        return;
    }

    let lastCreatedId = null;

    const presets = {
        list: {
            method: 'GET',
            url: '/api/portofolio',
            body: ''
        },
        search: {
            method: 'GET',
            url: '/api/portofolio?search=Photomatics',
            body: ''
        },
        show: {
            method: 'GET',
            url: '/api/portofolio/1',
            body: ''
        },
        notfound: {
            method: 'GET',
            url: '/api/portofolio/9999',
            body: ''
        },
        create: {
            method: 'POST',
            url: '/api/portofolio',
            body: JSON.stringify({
                judul: 'Sistem Monitoring API',
                tahun: '2026',
                kategori: 'Backend Engineering',
                deskripsi: 'REST API Laravel dengan Eloquent Resource dan validasi JSON.',
                link_github: 'https://github.com/zackyadrian88/Portofolio-125103009-Zacky'
            }, null, 2)
        },
        invalid: {
            method: 'POST',
            url: '/api/portofolio',
            body: JSON.stringify({
                judul: '',
                tahun: ''
            }, null, 2)
        },
        update: {
            method: 'PUT',
            url: '/api/portofolio/1',
            body: JSON.stringify({
                kategori: 'Database & API Engineering'
            }, null, 2)
        },
        delete: {
            method: 'DELETE',
            url: '/api/portofolio/1',
            body: ''
        },
        skills: {
            method: 'GET',
            url: '/api/skills?search=Laravel',
            body: ''
        }
    };

    function syncPayloadVisibility() {
        const hasBody = methodEl.value === 'POST' || methodEl.value === 'PUT';
        payloadGroup.style.display = hasBody ? 'block' : 'none';
    }

    function setStatusBadge(status, text) {
        statusBadge.className = 'api-status-badge';
        if (status >= 200 && status < 300) {
            statusBadge.classList.add('api-status-ok');
        } else if (status >= 400) {
            statusBadge.classList.add('api-status-err');
        }
        statusBadge.textContent = text;
    }

    async function refreshLiveTable() {
        try {
            const res = await fetch('/api/portofolio', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) {
                return;
            }
            const json = await res.json();
            const items = Array.isArray(json.data) ? json.data : [];

            liveBody.innerHTML = '';
            if (items.length === 0) {
                liveBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Belum ada data portofolio.</td></tr>';
                return;
            }

            items.forEach(function (item) {
                const tr = document.createElement('tr');
                [item.id, item.judul, item.tahun, item.kategori].forEach(function (val) {
                    const td = document.createElement('td');
                    td.textContent = val ?? '';
                    tr.appendChild(td);
                });
                liveBody.appendChild(tr);
            });
        } catch (err) {
            // Keep existing table rows if live refresh fails
        }
    }

    async function sendRequest() {
        const method = methodEl.value;
        const url = urlEl.value.trim() || '/api/portofolio';
        const options = {
            method: method,
            headers: {
                'Accept': 'application/json'
            }
        };

        if (method === 'POST' || method === 'PUT') {
            options.headers['Content-Type'] = 'application/json';
            options.body = payloadEl.value;
        }

        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        const start = performance.now();

        try {
            const res = await fetch(url, options);
            const elapsed = Math.round(performance.now() - start);
            durationEl.textContent = elapsed + ' ms';
            setStatusBadge(res.status, res.status + ' ' + res.statusText);

            if (res.status === 204) {
                responseBody.textContent = '(204 No Content — resource berhasil dihapus)';
            } else {
                const text = await res.text();
                try {
                    const parsed = JSON.parse(text);
                    if (method === 'POST' && res.status === 201 && parsed.data && parsed.data.id) {
                        lastCreatedId = parsed.data.id;
                    }
                    responseBody.textContent = JSON.stringify(parsed, null, 2);
                } catch (parseErr) {
                    responseBody.textContent = text;
                }
            }

            if ((method === 'POST' || method === 'PUT' || method === 'DELETE') && res.ok) {
                await refreshLiveTable();
            }
        } catch (err) {
            setStatusBadge(0, 'NETWORK ERROR');
            durationEl.textContent = '';
            responseBody.textContent = String(err);
        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Kirim Request';
        }
    }

    document.getElementById('apiPresets').addEventListener('click', function (e) {
        const btn = e.target.closest('[data-preset]');
        if (!btn) {
            return;
        }

        const key = btn.getAttribute('data-preset');
        const preset = presets[key];
        if (!preset) {
            return;
        }

        methodEl.value = preset.method;
        if ((key === 'update' || key === 'delete') && lastCreatedId !== null) {
            urlEl.value = '/api/portofolio/' + lastCreatedId;
        } else {
            urlEl.value = preset.url;
        }

        if (preset.body) {
            payloadEl.value = preset.body;
        }
        syncPayloadVisibility();
        sendRequest();
    });

    methodEl.addEventListener('change', syncPayloadVisibility);
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendRequest();
    });

    if (refreshBtn) {
        refreshBtn.addEventListener('click', refreshLiveTable);
    }

    syncPayloadVisibility();
});
