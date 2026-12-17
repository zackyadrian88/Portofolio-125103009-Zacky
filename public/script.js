$(document).ready(function () {

    const toggleBtn = document.getElementById('toggleDetailBtn');
    const detailInfo = document.getElementById('detailInfo');

    if (toggleBtn && detailInfo) {
        toggleBtn.addEventListener('click', function () {
            detailInfo.classList.toggle('d-none');

            toggleBtn.textContent = detailInfo.classList.contains('d-none')
                ? 'Lihat Jam Operasional'
                : 'Sembunyikan Jam Operasional';
        });
    }

    const provinsiSelect = document.getElementById('provinsi');
    const kotaSelect = document.getElementById('kota');

    if (provinsiSelect && kotaSelect) {
        provinsiSelect.addEventListener('change', async function () {
            const selectedOption = this.options[this.selectedIndex];
            const provinceId = selectedOption ? selectedOption.getAttribute('data-id') : '';

            if (!provinceId) {
                kotaSelect.innerHTML = '<option value="">Pilih kota / kabupaten</option>';
                kotaSelect.disabled = true;
                return;
            }

            kotaSelect.disabled = true;
            kotaSelect.innerHTML = '<option value="">Memuat daftar kota...</option>';

            try {
                const res = await fetch('/contact/kota/' + encodeURIComponent(provinceId));
                if (!res.ok) {
                    throw new Error('HTTP ' + res.status);
                }

                const data = await res.json();
                kotaSelect.innerHTML = '<option value="">Pilih kota / kabupaten</option>';

                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(function (k) {
                        const opt = document.createElement('option');
                        opt.value = k.name;
                        opt.textContent = k.name;
                        kotaSelect.appendChild(opt);
                    });
                    kotaSelect.disabled = false;
                } else {
                    kotaSelect.innerHTML = '<option value="">Data kota tidak tersedia (API offline)</option>';
                }
            } catch (err) {
                kotaSelect.innerHTML = '<option value="">Gagal memuat kota (API offline)</option>';
            }
        });
    }

    function showAlert(type, message) {
        $('#formAlert')
            .removeClass('d-none alert-success alert-danger alert-warning alert-info')
            .addClass('alert-' + type)
            .html(message);
    }

    function hideAlert() {
        $('#formAlert').addClass('d-none').text('');
    }

    $('#contactForm').on('submit', function (e) {
        e.preventDefault();

        const $submitBtn = $('#submitBtn');

        const nama = $('#nama').val().trim();
        const email = $('#email').val().trim();
        const pesan = $('#pesan').val().trim();

        if (nama === '' || pesan === '') {
            showAlert('danger', '⚠️ <strong>Validasi gagal:</strong> Nama dan Pesan tidak boleh kosong!');
            return;
        }

        const formData = $(this).serialize();
        console.log('[Debug] Data terserialisasi:', formData);

        $submitBtn.prop('disabled', true).text('Memproses...');
        hideAlert();

        $.ajax({
            url: $(this).attr('action') || '/contact',
            method: 'POST',
            data: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .done(function (response) {
            const safeNama = $('<div>').text(response.nama || nama).html();
            const wilayahParts = [response.kota, response.provinsi].filter(Boolean);
            const wilayahText = wilayahParts.length > 0
                ? ' (' + $('<div>').text(wilayahParts.join(', ')).html() + ')'
                : '';

            showAlert('success', '✅ <strong>Pesan Terkirim:</strong> Terima kasih, <strong>' +
                safeNama + '</strong>' + wilayahText + '. Pesan Anda telah disimpan ke database.');
            $('#contactForm')[0].reset();
            if (kotaSelect) {
                kotaSelect.innerHTML = '<option value="">Pilih kota / kabupaten</option>';
                kotaSelect.disabled = true;
            }
        })
        .fail(function (xhr) {
            const errors = xhr.responseJSON && xhr.responseJSON.errors;
            const firstError = errors ? Object.values(errors)[0][0] : null;
            const msg = firstError || (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan saat mengirim pesan.';
            const safeMsg = $('<div>').text(msg).html();
            showAlert('danger', '⚠️ <strong>Gagal mengirim:</strong> ' + safeMsg);
        })
        .always(function () {
            $submitBtn.prop('disabled', false).text('Kirim Pesan');
        });
    });

});
