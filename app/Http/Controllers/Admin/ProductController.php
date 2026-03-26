<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('categories')->orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'cost_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'image'       => 'nullable|image|max:2048',
            'images.*'    => 'nullable|image|max:2048',
        ]);

        // Validar margen de ganancia (mínimo 5%)
        if ($request->cost_price > 0 && $request->price > 0) {
            $margin = (($request->price - $request->cost_price) / $request->price) * 100;
            if ($margin < 5) {
                return back()
                    ->withErrors(['price' => 'El margen de ganancia debe ser de al menos 5%. (Margen actual: ' . round($margin, 2) . '%)'])
                    ->with('error', 'No se ha podido guardar el producto: El margen de ganancia (' . round($margin, 2) . '%) es inferior al mínimo permitido del 5%.')
                    ->withInput();
            }
        }

        $data = $request->except(['image', 'images', 'category_ids']);

        // Keep legacy category text for backward-compat (using first selected)
        $firstCatId = $request->category_ids[0] ?? null;
        $cat = Category::find($firstCatId);
        $data['category'] = $cat ? $cat->slug : null;
        $data['category_id'] = $firstCatId;

        if ($request->hasFile('image')) {
            $data['image'] = self::saveImageToPublic($request->file('image'));
        }

        $product = Product::create($data);
        $product->categories()->sync($request->category_ids);

        // Multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = self::saveImageToPublic($file);
                $product->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'cost_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'image'       => 'nullable|image|max:2048',
            'images.*'    => 'nullable|image|max:2048',
            'delete_images.*' => 'nullable|integer|exists:product_images,id',
        ]);

        // Validar margen de ganancia (mínimo 5%)
        if ($request->cost_price > 0 && $request->price > 0) {
            $margin = (($request->price - $request->cost_price) / $request->price) * 100;
            if ($margin < 5) {
                return back()
                    ->withErrors(['price' => 'El margen de ganancia debe ser de al menos 5%. (Margen actual: ' . round($margin, 2) . '%)'])
                    ->with('error', 'No se han guardado los cambios: El margen de ganancia (' . round($margin, 2) . '%) es inferior al mínimo permitido del 5%.')
                    ->withInput();
            }
        }

        $data = $request->except(['image', 'images', 'delete_images', 'category_ids']);

        // Keep legacy category text (first selected)
        $firstCatId = $request->category_ids[0] ?? null;
        $cat = Category::find($firstCatId);
        $data['category'] = $cat ? $cat->slug : null;
        $data['category_id'] = $firstCatId;

        if ($request->hasFile('image')) {
            if ($product->image) {
                self::deletePublicImage($product->image);
            }
            $data['image'] = self::saveImageToPublic($request->file('image'));
        }

        $product->update($data);
        $product->categories()->sync($request->category_ids);

        // Delete requested images
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = $product->images()->find($imageId);
                if ($img) {
                    self::deletePublicImage($img->path);
                    $img->delete();
                }
            }
        }

        // Add new multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = self::saveImageToPublic($file);
                $product->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            self::deletePublicImage($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    public function dataTable()
    {
        $products = Product::with('categories')->orderBy('created_at', 'desc')->get();

        $data = $products->map(function ($product) {
            $imageHtml = $product->image
                ? '<img src="' . asset($product->image) . '" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" loading="lazy">'
                : '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 8px;"><i class="bi bi-image text-muted"></i></div>';

            $stockClass = $product->stock < 5 ? 'danger' : 'info';
            
            // Multiple categories as badges
            $categoriesHtml = '';
            if ($product->categories->count() > 0) {
                foreach ($product->categories as $c) {
                    $categoriesHtml .= '<span class="badge bg-secondary me-1">' . $c->name . '</span>';
                }
            } else {
                $categoryName = ucfirst(str_replace('_', ' ', $product->category ?? 'Sin categoría'));
                $categoriesHtml = '<span class="badge bg-secondary">' . $categoryName . '</span>';
            }

            // Profit margin
            $marginHtml = '';
            if ($product->cost_price && $product->cost_price > 0) {
                $margin = round((($product->price - $product->cost_price) / $product->price) * 100, 1);
                $mClass = $margin >= 30 ? 'success' : ($margin >= 10 ? 'warning' : 'danger');
                $marginHtml = '<br><small class="text-' . $mClass . '">' . $margin . '% margen</small>';
            }

            return [
                'image'      => $imageHtml,
                'name'       => $product->name,
                'category'   => $categoriesHtml,
                'cost_price' => $product->cost_price
                    ? '<span class="text-muted">$' . number_format($product->cost_price, 2) . '</span>'
                    : '<span class="text-muted opacity-50">—</span>',
                'price'      => '$' . number_format($product->price, 2) . $marginHtml,
                'stock'      => '<span class="badge bg-' . $stockClass . '">' . $product->stock . ' uds.</span>',
                'actions'    => '
                    <div class="btn-group">
                        <a href="' . route('admin.products.edit', $product) . '" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="' . route('admin.products.destroy', $product) . '" method="POST" class="d-inline"
                              onsubmit="return confirm(\'¿Eliminar este producto?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                ',
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Save an uploaded image file directly into public/uploads/products/
     * This avoids the need for `php artisan storage:link` (not available on InfinityFree).
     *
     * @return string  relative path stored in DB, e.g. "uploads/products/abc123.jpg"
     */
    protected static function saveImageToPublic(\Illuminate\Http\UploadedFile $file): string
    {
        $folder = public_path('uploads/products');
        if (!file_exists($folder)) {
            mkdir($folder, 0775, true);
        }
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $filename);
        return 'uploads/products/' . $filename;
    }

    /**
     * Delete an image stored in public/uploads/
     */
    protected static function deletePublicImage(string $path): void
    {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
