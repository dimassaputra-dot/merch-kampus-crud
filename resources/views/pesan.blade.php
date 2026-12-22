<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pesanan Souvenir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>Form Pesanan Souvenir</h3>
  <form>
    <div class="mb-3">
      <label class="form-label">Nama penerima</label>
      <input type="text" name="nama" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Provinsi</label>
      <select id="provinsi" name="provinsi" class="form-select">
        <option value="">Pilih provinsi</option>
        @foreach ($provinsi as $p)
          <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Kota / Kabupaten</label>
      <select id="kota" name="kota" class="form-select">
        <option value="">Pilih kota</option>
      </select>
    </div>
  </form>
</div>

<script>
document.getElementById('provinsi').addEventListener('change', async function () {
  const kota = document.getElementById('kota');
  kota.innerHTML = '<option value="">Memuat...</option>';
  const res = await fetch('/pesan/kota/' + this.value);
  const data = await res.json();
  kota.innerHTML = '<option value="">Pilih kota</option>';
  data.forEach(k => {
    kota.innerHTML += `<option value="${k.id}">${k.name}</option>`;
  });
});
</script>
</body>
</html>