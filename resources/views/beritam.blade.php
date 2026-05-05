<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>

<form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label class="block">Judul</label>
        <input type="text" name="judul" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-4">
        <label class="block">Isi Berita</label>
        <textarea name="caption" rows="5" class="border rounded w-full p-2" required></textarea>
    </div>

    <div class="mb-4">
        <label class="block">Upload Gambar</label>
        <input type="file" name="gambar" class="border rounded w-full p-2">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>