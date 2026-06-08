<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::withTrashed()
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:banner,spanduk,brosur,kartu_nama,sticker,undangan,kalender,polo_shirt,x_banner,roll_up,nota,lainnya',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'min_order'    => 'required|integer|min:1',
            'unit'         => 'required|in:lembar,pcs,meter,roll,set',
            'notes'        => 'nullable|string',
            'is_available' => 'boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_available'] = $request->boolean('is_available', true);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:banner,spanduk,brosur,kartu_nama,sticker,undangan,kalender,polo_shirt,x_banner,roll_up,nota,lainnya',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'min_order'    => 'required|integer|min:1',
            'unit'         => 'required|in:lembar,pcs,meter,roll,set',
            'notes'        => 'nullable|string',
            'is_available' => 'boolean',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_available'] = $request->boolean('is_available');

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete
        return back()->with('success', 'Produk berhasil dinonaktifkan.');
    }

    public function restore(int $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();
        return back()->with('success', 'Produk berhasil dipulihkan.');
    }
}