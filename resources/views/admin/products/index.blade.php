<x-app-admin>
<div class="container mt-4">

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Produk</h4>

            <a href="{{ route('products.create') }}" 
               class="btn btn-primary btn-sm">
                Tambah Produk
            </a>
        </div>

        <div class="card-body text-dark">

            <table class="table table-striped table-bordered">
                
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $product->kode }}</td>

                        <td>{{ $product->nama }}</td>

                        <td>{{ $product->satuan }}</td>

                        <td>
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>

                        <td>

                            {{-- Tombol Edit --}}
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Data produk belum ada
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </div>
</div>
</x-app-admin>