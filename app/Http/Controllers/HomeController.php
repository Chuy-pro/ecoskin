<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware("auth");
        $this->middleware("security:auth");
    }

    /**
     * Show the application dashboard with search and pagination.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Búsqueda
        $search = $request->input('search', '');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%");
            });
        }

        // Filtro de categoría
        $category = $request->input('category', '');
        if (!empty($category)) {
            $query->whereHas('categories', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        // Paginación (12 productos por página)
        $products = $query->with('categories')->orderBy('created_at', 'desc')->paginate(12);

        // Mantener parámetros de búsqueda en la paginación
        $products->appends(['search' => $search, 'category' => $category]);

        // Estadísticas generales (sin filtro)
        $allProducts = Product::all();

        // Categorías disponibles (ahora dinámicas)
        $categories = Category::pluck('name', 'slug')->toArray();

        // Conteo por categoría (usando la relación pivot)
        $categoryCounts = DB::table('category_product')
            ->join('categories', 'category_product.category_id', '=', 'categories.id')
            ->selectRaw('categories.slug, count(*) as total')
            ->groupBy('categories.slug')
            ->pluck('total', 'slug');

        // Categorías amigables (dinámicas)
        $friendlyCategories = Category::pluck('name', 'slug')->toArray();

        return view("home", [
            'products' => $products,
            'search' => $search,
            'category' => $category,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'totalProducts' => $allProducts->count(),
            'avgPrice' => $allProducts->avg('price') ?? 0,
            'friendlyCategories' => $friendlyCategories, // Added this line
        ]);
    }
}
