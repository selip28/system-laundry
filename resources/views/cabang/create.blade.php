<h1>Tambah Cabang</h1>

<form action="{{ route('cabang.store') }}" method="POST">
    @csrf

    <input type="text" name="nama_cabang" placeholder="Nama Cabang"><br><br>

    <textarea name="alamat" placeholder="Alamat"></textarea><br><br>

   <input type="text" name="no_telp" placeholder="No Telp">

    <button type="submit">Simpan</button>
</form>