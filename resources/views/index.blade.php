<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Guru Dan Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
      <h2 class="text-center mb-5">
        Data Siswa
      </h2>
 @if(session('success_siswa'))
   <div class="alert alert-success" id="success-siswa-alert">
     {{ session('success_siswa') }}
   </div>
   <script>
     setTimeout(function() {
       document.getElementById('success-siswa-alert').style.display = 'none';
     }, 2000);
   </script>
@endif
    <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nis</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Kelas</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
    @php
      $no = 1;
    @endphp
  @foreach ($asset as $item)
  <tbody>
    <tr>
    <td>{{ $no++ }}</td>
    <td>{{ $item->nis }}</td>
    <td>{{ $item->nama }}</td>
    <td>{{ $item->jk }}</td>
    <td>{{ $item->kelas }}</td>
      <td>
        <a href="/editSiswa/{{ $item->id }}" class="btn btn-warning">Edit</a>
        <a href="/siswaDelete/{{ $item->id }}" class="btn btn-danger">Delete</a>
      </td>
    </tr> 
  </tbody>
 @endforeach
</table>
 <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Data Siswa</a>
 <hr class="my-5">
  <h2 class="text-center mb-5">
    Data Guru
  </h2>
  @if(session('success_guru'))
   <div class="alert alert-success" id="success-guru-alert">
     {{ session('success_guru') }}
   </div>
   <script>
     setTimeout(function() {
       document.getElementById('success-guru-alert').style.display = 'none';
     }, 2000);
   </script>
@endif
 <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Kode Guru</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Mapel</th>
      <th scope="col">Status</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
    @php
      $no = 1;
    @endphp
  @foreach ($data as $timun)
  <tbody>
    <tr>
      <td>{{ $no++ }}</td>
      <td>{{ $timun->nog }}</td>
      <td>{{ $timun->nama }}</td>
      <td>{{ $timun->jk }}</td>
      <td>{{ $timun->mapel }}</td>
      <td>{{ $timun->stats }}</td>
      <td>
        <a href="/editGuru/{{ $timun->id }}" class="btn btn-warning">Edit</a>
        <a href="/guruDelete/{{ $timun->id }}" class="btn btn-danger">Delete</a>
      </td>
    </tr> 
  </tbody>
 @endforeach
</table>

  <a href="{{ route('guru.create') }}" class="btn btn-primary">+ Tambah Data Guru</a>

<hr class="my-5">

  <h1>Daftar Berita</h1>

  @if(session('success_berita'))
   <div class="alert alert-success" id="success-berita-alert">
     {{ session('success_berita') }}
   </div>
   <script>
     setTimeout(function() {
       document.getElementById('success-berita-alert').style.display = 'none';
     }, 2000);
   </script>
@endif

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Caption</th>
            <th>Gambar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($beritas as $beritanya)
            <tr>
                <td>{{ $beritanya->judul }}</td>
                <td>{{ $beritanya->caption }}</td>
                <td>
                    @if($beritanya->gambar)
                        <img src="{{ asset('storage/' . $beritanya->gambar) }}" 
                             alt="gambar berita" 
                             width="150">
                    @else
                        <span>- Tidak ada gambar -</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('berita.create') }}">Tambah Berita</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>