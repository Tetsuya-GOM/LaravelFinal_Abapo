<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Club;

class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::withCount('events')->orderBy('name')->get();

        return view('clubs.index', compact('clubs'));
    }

    public function show(Club $club)
    {
        $club->load('events');

        return view('clubs.show', compact('club'));
    }
}
