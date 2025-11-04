<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
   public function index(Request $request)
{
    // Start a query builder
    $query = \App\Models\Movie::query();

    // ✅ Search by title
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // ✅ Filter by genre
    if ($request->filled('genre')) {
        $query->where('genre', $request->genre);
    }

    // ✅ Sort options
    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'highest':
                $query->orderBy('rating', 'desc');
                break;
            case 'lowest':
                $query->orderBy('rating', 'asc');
                break;
        }
    } else {
        $query->latest(); // default newest first
    }

    // ✅ Get all movies after applying filters
    $movies = $query->get();

    // ✅ Define genres (you can modify or expand this list)
    $genres = ['Action', 'Comedy', 'Drama', 'Romance', 'Thriller', 'Sci-Fi'];

    return view('movies.index', compact('movies', 'genres'));
}


    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'title' => 'required|max:255',
    'rating' => 'required|integer|min:1|max:5',
    'review' => 'required',
    'poster' => 'nullable|url',
    'genre' => 'nullable|string|max:50',
    'release_year' => 'nullable|integer|min:1888|max:' . date('Y'),
]);


        Movie::create($request->all());

        return redirect()->route('movies.index')->with('success', 'Movie added successfully!');
    }

    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required|max:255',
            'rating' => 'required|integer|between:1,5',
            'review' => 'required'
        ]);

        $movie->update($request->all());

        return redirect()->route('movies.index')->with('success', 'Movie updated successfully!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('movies.index')->with('success', 'Movie deleted successfully!');
    }
}
