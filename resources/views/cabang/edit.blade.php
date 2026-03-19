<h1>Edit Cabang</h1>

<form action="{{ route('cabang.update', $cabang->id_cabang) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama_cabang" value="{{ $cabang->nama_cabang }}"><br><br>

    <textarea name="alamat">{{ $cabang->alamat }}</textarea><br><br>

    <input type="text" name="no_telp" value="{{ $cabang->no_telp }}"><br><br>

    <button type="submit">Update</button>
</form>