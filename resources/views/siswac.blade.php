<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
  <form action="{{ route('siswa.store') }}" method="POST">
    @csrf
  <h2 class="text-center">Tambah Data Siswa</h2>

  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="number" class="form-control" id="nis" name="nis" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name="nama" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
    <select class="form-select" id="jk" name="jk" required> 
        <option value="Laki-Laki">Laki-Laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" class="form-control" id="kelas" name="kelas" required>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>

 </form>
  <br>
 <a href="{{ route('sekolah.index') }}" class="btn btn-primary">Batal</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>