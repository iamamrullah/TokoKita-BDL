
function konfirmasiHapus(nama) {
    const yakin = confirm(
        `Apakah kamu yakin ingin menghapus ${nama}?`
    );

    if (yakin) {
        alert(
            `Konfirmasi berhasil untuk ${nama}. Fitur hapus akan dihubungkan dengan backend.`
        );
    }
}
