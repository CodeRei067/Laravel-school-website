<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Edit Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
  <form action="/updateGuru/{{ $data->id }}" method="POST">
    @csrf
     <h2 class="text-center">Edit Data Guru</h2>

  <div class="mb-3">
    <label class="form-label">Kode Guru</label>
    <input type="number" class="form-control" id="nog" name="nog" value="{{ $data->nog }}">
  </div>

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name="nama" value="{{ $data->nama }}">
  </div>

  <div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
  <select class="form-select" id="jk" name="jk">
    <option value="Laki-Laki" {{ $data->jk == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
    <option value="Perempuan" {{ $data->jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
  </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Mata Pelajaran</label>
    <input type="text" class="form-control" id="mapel" name="mapel" value="{{ $data->mapel }}">
  </div>

  <div class="mb-3">
    <label class="form-label">Status</label>
  <select class="form-select" id="stats" name="stats">
    <option value="Guru Tidak Tetap" {{ $data->stats == 'Guru Tidak Tetap' ? 'selected' : '' }}>Guru Tidak Tetap</option>
    <option value="Guru Tetap Yayasan" {{ $data->stats == 'Guru Tetap Yayasan' ? 'selected' : '' }}>Guru Tetap Yayasan</option>
  </select>
  </div>

  <button type="submit" class="btn btn-primary">Update</button>

 </form>
  <br>
 <a href="{{ route('sekolah.index') }}" class="btn btn-primary">Batal</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>