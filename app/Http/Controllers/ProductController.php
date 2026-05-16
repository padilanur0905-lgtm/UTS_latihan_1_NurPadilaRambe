<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan semua data produk
    public function index()
    {
        $products = Product::all();

        return view('admin.products.index', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        return view('admin.products.create');
    }

    // Menyimpan data produk
    public function store(Request $request)
    {
        $request->validate([
            'kode'   => 'required|unique:products,kode',
            'nama'   => 'required',
            'satuan' => 'required',
            'harga'  => 'required|numeric',
        ]);

        Product::create([
            'kode'   => $request->kode,
            'nama'   => $request->nama,
            'satuan' => $request->satuan,
            'harga'  => $request->harga,
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan');
    }

    // Menampilkan form edit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    // Update data produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode'   => 'required',
            'nama'   => 'required',
            'satuan' => 'required',
            'harga'  => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'kode'   => $request->kode,
            'nama'   => $request->nama,
            'satuan' => $request->satuan,
            'harga'  => $request->harga,
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diupdate');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus');
    }
}