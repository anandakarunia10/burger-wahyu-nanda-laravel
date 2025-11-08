<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::all();
        $title = 'Daftar Barang';
        
        return view('frontpages.landingpages', compact('products', 'title'));
    }
}