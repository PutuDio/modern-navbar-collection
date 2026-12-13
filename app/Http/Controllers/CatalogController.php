<?php

namespace App\Http\Controllers;

use App\Models\Navbar;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('q');

        $navbars = Navbar::published()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->search($search)
            ->get();

        // Daftar kategori unik untuk tombol filter
        $categories = Navbar::published()->get()->unique('category')->values();

        return view('catalog', compact('navbars', 'categories', 'category', 'search'));
    }
}