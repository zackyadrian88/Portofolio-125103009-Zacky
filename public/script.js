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
            showAlert('success', '✅ <strong>Pesan Terkirim:</strong> Terima kasih, <strong>' +
                safeNama + '</strong>. Pesan Anda telah disimpan ke database.');
            $('#contactForm')[0].reset();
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
