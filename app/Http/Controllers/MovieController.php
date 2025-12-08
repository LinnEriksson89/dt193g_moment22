<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Movie::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name"    => "required|string|max:128",
            "year"    => "gt:1800|max:4",
            "watched" => "boolean:strict",
        ]);

        return Movie::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(movie $movie)
    {
        $id         = $movie->id;
        $foundMovie = Movie::find($id);

        return $foundMovie;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, movie $movie)
    {
        
        $request->validate([
            "name"    => "required|string|max:128",
            "year"    => "gt:1800|max:4",
            "watched" => "boolean:strict",
        ]);
        
        $id         = $movie->id;
        $foundMovie = Movie::find($id);
        $foundMovie->update($request->all());

        return $foundMovie;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(movie $movie)
    {
        $id         = $movie->id;
        $foundMovie = Movie::find($id);
        $foundMovie->delete();

        return response()->json([
            "Filmen har raderats.",
        ]);
    }
}
