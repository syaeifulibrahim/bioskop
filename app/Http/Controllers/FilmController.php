<?php

namespace App\Http\Controllers;
use App\Models\Film;
use App\Http\Controllers\Controller;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::all();
        return view('films.index', compact('films'));


    }
}
