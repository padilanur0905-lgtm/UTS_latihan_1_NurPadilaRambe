<h2>Edit Produk</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="kode" value="{{ $product->kode }}">
    <input type="text" name="nama" value="{{ $product->nama }}">
    <input type="text" name="satuan" value="{{ $product->satuan }}">
    <input type="number" name="harga" value="{{ $product->harga }}">

    <button type="submit">Update</button>
</form>