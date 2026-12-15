document.addEventListener('DOMContentLoaded', function() {
    // Konfirmasi Hapus Data
    const hapusButtons = document.querySelectorAll('.btn-hapus');
    hapusButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
                e.preventDefault();
            }
        });
    });
});