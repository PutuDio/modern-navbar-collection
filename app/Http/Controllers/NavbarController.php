<?php

namespace App\Http\Controllers;

use App\Models\Navbar;

class NavbarController extends Controller
{
    public function show(Navbar $navbar)
    {
        abort_unless($navbar->is_published, 404);

        return view('navbar.show', compact('navbar'));
    }
}