<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado correctamente.');
    }

    public function dataTable()
    {
        $products = Product::orderBy('created_at', 'desc')->get();

        $data = $products->map(function ($product) {
            $imageHtml = $product->image
                ? '<img src="' . asset('storage/' . $product->image) . '" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">'
                : '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 8px;"><i class="bi bi-image text-muted"></i></div>';

            $stockClass = $product->stock < 5 ? 'danger' : 'info';

            return [
            'image' => $imageHtml,
            'name' => $product->name,
            'category' => '<span class="badge bg-secondary">' . ucfirst($product->category) . '</span>',
            'price' => '$' . number_format($product->price, 2),
            'stock' => '<span class="badge bg-' . $stockClass . '">' . $product->stock . ' unidades</span>',
            'actions' => '
                    <div class="btn-group">
                        <a href="' . route('admin.products.edit', $product) . '" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="' . route('admin.products.destroy', $product) . '" method="POST" class="d-inline" onsubmit="return confirm(\'¿Estás seguro de eliminar este producto?\')">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                '
            ];
        });

        return response()->json(['data' => $data]);
    }
}
