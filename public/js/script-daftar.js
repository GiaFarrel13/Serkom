document.getElementById('daftarForm').addEventListener('submit', function(e) {
  e.preventDefault();

  // Validasi sudah di-handle oleh HTML required
  document.getElementById('popup').style.display = 'flex';
});

document.getElementById('btnMasuk').addEventListener('click', function() {
  window.location.href = "halamanlogin.html";
});
