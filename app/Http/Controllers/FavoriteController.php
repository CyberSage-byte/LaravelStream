<?php

namespace App\Http\Controllers;

use App\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{

    public function index()
    {
        $favorites = Auth::user()
            ->favorites()
            ->get(['imdb_id', 'title', 'poster']);

        return response()->json($favorites);
    }

    public function store(Request $request)
    {
        $request->validate([
            'imdb_id' => 'required|string|max:20',
            'title'   => 'required|string|max:255',
            'poster'  => 'required|string|max:500',
        ]);

        $movie = Movie::firstOrCreate(
            ['imdb_id' => $request->imdb_id],
            [
                'title'  => $request->title,
                'poster' => $request->poster,
            ]
        );

        Auth::user()->favorites()->syncWithoutDetaching([$movie->id]);

        return response()->json(['message' => 'Movie added to favorites'], 201);
    }

    public function destroy($imdb_id)
    {
        $movie = Movie::where('imdb_id', $imdb_id)->first();

        if (! $movie) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        Auth::user()->favorites()->detach($movie->id);

        return response()->json(['message' => 'Movie removed from favorites']);
    }
}