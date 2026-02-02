<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SukaController extends Controller
{
    public function store(Request $request)
    {
        Suka::firstOrCreate([
            'user_id'  => auth()->id(),
            'resep_id' => $request->resep_id,
        ]);

        return back();
    }
}
