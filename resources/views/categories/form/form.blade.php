<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->category_code ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="name" required  value="{{$item->name ?? ''}}">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>