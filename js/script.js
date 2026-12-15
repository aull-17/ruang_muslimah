function konfirmasiHapus(judul) {
    return confirm("Apakah Anda yakin ingin menghapus kajian: '" + judul + "'?");
}

function validasiFormKajian() {
    const judul = document.getElementById("judul").value.trim();
    const pemateri = document.getElementById("pemateri").value.trim();
    const deskripsi = document.getElementById("deskripsi").value.trim();

    if (judul === "" || pemateri === "" || deskripsi === "") {
        alert("Judul, Pemateri, dan Deskripsi tidak boleh kosong!");
        return false;
    }
    return true;
}