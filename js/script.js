// Validasi kolom wajib diisi. Form tetap dikirim ke PHP jika valid.
function tampilError(input, pesan) {
  var kotak = document.querySelector('.error[data-untuk="' + input.id + '"]');
  if (!kotak) {
    kotak = document.createElement('div');
    kotak.className = 'error';
    kotak.setAttribute('data-untuk', input.id);
    input.insertAdjacentElement('afterend', kotak);
  }
  kotak.textContent = pesan;
}
function wajibIsi(input, nama) {
  if (!input || input.value.trim() === '') {
    if (input) tampilError(input, nama + ' wajib diisi.');
    return false;
  }
  tampilError(input, '');
  return true;
}
var formTambah = document.getElementById('form-tambah');
if (formTambah) {
  formTambah.addEventListener('submit', function (e) {
    var hasil = [
      wajibIsi(document.getElementById('judul'), 'Judul tugas'),
      wajibIsi(document.getElementById('mata_kuliah'), 'Mata kuliah'),
      wajibIsi(document.getElementById('tenggat'), 'Tenggat')
    ];
    if (hasil.indexOf(false) !== -1) e.preventDefault();
  });
}
var formLogin = document.getElementById('form-login');
if (formLogin) {
  formLogin.addEventListener('submit', function (e) {
    var username = document.getElementById('username');
    var password = document.getElementById('password');
    var ok1 = wajibIsi(username, 'Username');
    var ok2 = wajibIsi(password, 'Password');
    if (ok2 && password.value.length < 6) {
      tampilError(password, 'Password minimal 6 karakter.');
      ok2 = false;
    }
    if (!ok1 || !ok2) e.preventDefault();
  });
}
var formCari = document.getElementById('form-cari');
if (formCari) {
  var kolomCari = document.getElementById('cari');
  var pilihStatus = document.getElementById('filter-status');
  var saring = function () {
    var kata = kolomCari.value.toLowerCase();
    var status = pilihStatus.value.toLowerCase();
    document.querySelectorAll('#tabel-tugas tbody tr').forEach(function (tr) {
      if (tr.cells.length < 6) return;
      var cocokKata = tr.textContent.toLowerCase().indexOf(kata) !== -1;
      var statusBaris = tr.cells[4].textContent.trim().toLowerCase();
      var cocokStatus = status === '' || statusBaris === status;
      tr.classList.toggle('sembunyi', !(cocokKata && cocokStatus));
    });
  };
  formCari.addEventListener('submit', function (e) { e.preventDefault(); saring(); });
  kolomCari.addEventListener('input', saring);
  pilihStatus.addEventListener('change', saring);
}
document.querySelectorAll('.hapus').forEach(function (tautan) {
  tautan.addEventListener('click', function (e) {
    if (!confirm('Hapus tugas ini?')) e.preventDefault();
  });
});
