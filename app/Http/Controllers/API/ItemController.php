<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ItemController extends Controller
{
    public function getItems()
{
    $url = 'https://raw.githubusercontent.com/senseihatakekakashi/ph-tourist-spots/refs/heads/main/data.json';

    try {
        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json([
                'data' => $response->json() // Wrap response under 'data' key
            ], 200);
        }

        return response()->json(['message' => 'External API returned an error'], $response->status());

    } catch (\Exception $e) {
        return response()->json(['message' => 'External API is currently unreachable'], 503);
    }
}

public function getItemById($id)
{
    $url = 'https://raw.githubusercontent.com/senseihatakekakashi/ph-tourist-spots/refs/heads/main/data.json';

    try {
        $response = Http::get($url);

        if ($response->successful()) {
            // Convert the array to a collection to use firstWhere
            $items = collect($response->json());
            
            // Search for the item matching the ID
            $item = $items->firstWhere('id', $id);

            if ($item) {
                return response()->json([
                    'data' => $item
                ], 200);
            }

            // Return 404 if the ID does not exist in the collection
            return response()->json(['message' => 'Tourist spot not found'], 404);
        }

        return response()->json(['message' => 'External API error'], $response->status());

    } catch (\Exception $e) {
        return response()->json(['message' => 'External API is unreachable'], 503);
    }
}
}
