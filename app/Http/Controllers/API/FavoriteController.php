<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Favorites; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    // The GET function (index)
    public function index()
    {
        // Simply fetch all favorites from the table
        $favorites = Favorites::all();

        return response()->json([
            'status' => 'success',
            'data' => $favorites
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|nullable|string|max:255',
            'type' => 'required|string|max:255',
            
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $favorite = Favorites::create([
            'name' => $request->name,
            'location' => $request->location,
            'type' => $request->type,
            
        ]);

        return response()->json([
            'message' => 'Spot saved to favorites successfully!',
            'data' => $favorite
        ], 201);
    }
}