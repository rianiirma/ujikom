<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FavoritController extends Controller
{
    public function store(Request $request)
    {
        Favorit::firstOrCreate([
            'user_id'  => auth()->id(),
            'resep_id' => $request->resep_id,
        ]);

        return back();
    }
}

