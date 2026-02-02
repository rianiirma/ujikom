<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'komentar' => 'required',
        ]);

        Komentar::create([
            'user_id'  => auth()->id(),
            'resep_id' => $request->resep_id,
            'komentar' => $request->komentar,
        ]);

        return back();
    }
}
