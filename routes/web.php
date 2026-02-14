<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// 1. Home - Optimized with Pagination for Featured Deals
Route::get('/', function () {
    // Changed ->get() to ->paginate() to allow for Next/Previous buttons
    $featuredProducts = Product::where('is_featured', true)
        ->latest()
        ->paginate(4); // Shows 4 featured deals per page

    return view('welcome', compact('featuredProducts'));
})->name('home');

// 2. Shop - Full listing with Search, Filters, and Pagination
Route::get('/shop', function (Request $request) {
    $search = $request->query('search', '');
    $category = $request->query('category', '');
    $sort = $request->query('sort', 'latest');

    $query = Product::query();

    if ($search) $query->where('name', 'like', "%{$search}%");
    if ($category) $query->where('category', 'like', "{$category}%");

    if ($sort === 'price_asc') $query->orderBy('price', 'asc');
    elseif ($sort === 'price_desc') $query->orderBy('price', 'desc');
    else $query->latest();

    $products = $query->paginate(12)->withQueryString();

    // Define the variables carefully (Watch the Capital Letters!)
    $phoneCount = Product::where('category', 'LIKE', 'Refurbished%')->count();
    $accessoryCount = Product::where('category', 'LIKE', 'Accessories%')->count();
    $spareCount = Product::where('category', 'LIKE', 'Spares%')->count();

    return view('shop', [
        'products' => $products,
        'search' => $search,
        'category' => $category,
        'sort' => $sort,
        'phoneCount' => $phoneCount,
        'accessoryCount' => $accessoryCount,
        'spareCount' => $spareCount // Make sure this matches the variable above!
    ]);
})->name('shop');

// 3. Product Details
Route::get('/shop/{id}', function ($id) {
    $product = Product::findOrFail($id);
    $relatedProducts = Product::where('id', '!=', $id)
        ->take(3)
        ->get();
    return view('product-details', compact('product', 'relatedProducts'));
})->name('product.details');

// 4. Static Pages
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/services', fn() => view('services'))->name('services');

// 5. Contact Form Handler
Route::post('/contact-send', function (Request $request) {
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'nullable|email',
        'phone'   => 'required|string',
        'service' => 'nullable|string',
        'message' => 'required|string',
    ]);

    return back()->with('success', 'Your message has been sent successfully!');
})->name('contact.send');
