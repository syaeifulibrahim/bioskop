<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        return view('films.index', [
            'films' => Film::all()
        ]);
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required|integer|min:1000'
        ]);

        Film::create($request->all());

        return redirect('/dashboard/films')->with('success', 'Film ditambahkan');
    }
}
