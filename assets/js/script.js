document.addEventListener("submit", function (e) {
  var form = e.target;
  if (form.classList.contains("form-hapus")) {
    var nama = form.dataset.nama || "data ini";
    if (!confirm("Yakin ingin menghapus " + nama + "?")) {
      e.preventDefault();
    }
  }
});
