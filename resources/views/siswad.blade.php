<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
  <form action="/updateSiswa/{{ $data->id }}" method="POST">
    @csrf
  <h2 class="text-center">Edit Data Siswa</h2>

  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="number" class="form-control" id="nis" name="nis" value="{{ $data->nis }}">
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
    <label class="form-label">Kelas</label>
    <input type="text" class="form-control" id="kelas" name="kelas" value="{{ $data->kelas }}">
  </div>

  <button type="submit" class="btn btn-primary">Update</button>

 </form>
  <br>
 <a href="{{ route('guru.index') }}" class="btn btn-primary">Batal</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>