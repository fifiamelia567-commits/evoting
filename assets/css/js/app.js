
document.addEventListener('DOMContentLoaded', function () {

    const votingForm = document.getElementById('votingForm');

    if (votingForm) {
        votingForm.addEventListener('submit', function (event) {
            const pilihan = document.querySelector(
                'input[name="candidate_id"]:checked'
            );

            if (!pilihan) {
                event.preventDefault();
                alert('Silakan pilih salah satu kandidat terlebih dahulu.');
                return;
            }

            const konfirmasi = confirm(
                'Apakah Anda yakin dengan pilihan ini? ' +
                'Suara yang sudah dikirim tidak dapat diubah.'
            );

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            const pesan = element.dataset.confirm;

            if (!confirm(pesan)) {
                event.preventDefault();
            }
        });
    });

});
