<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // 1. Category Filter (Matches Smartphone or Accessory)
        if ($request->filled('category')) {
            $query->where('category', 'LIKE', trim($request->category) . '%');
        }

        // 2. Search Filter (Matches Name or Description)
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm);
            });
        }

        // 3. Precision Sorting Logic
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        // 4. Final Results with Query Retention
        $products = $query->paginate(15)->withQueryString();

        return view('shop', [
            'products' => $products,
            'search'   => $request->search,
            'sort'     => $sort,
            'selectedCategory' => $request->category
        ]);
    }
}
