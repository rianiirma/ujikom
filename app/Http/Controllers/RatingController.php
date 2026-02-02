<?php
namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        Rating::updateOrCreate(
            [
                'user_id'  => Auth::id(),
                'resep_id' => $request->resep_id,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        return back();
    }
}
