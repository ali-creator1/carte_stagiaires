<?php

namespace App\Http\Controllers;

use App\Models\Carte;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class CarteController extends Controller
{
    public function index()
    {
        $cartes = Carte::with('stagiaire')->get();

        return view('cartes.index', compact('cartes'));
    }

    public function create()
    {
        $stagiaires = Stagiaire::all();

        return view('cartes.create', compact('stagiaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_carte' => 'required|string|max:100',
            'date_expiration' => 'required|date',
            'stagiaire_id' => 'required|exists:stagiaires,id|unique:cartes,stagiaire_id',
        ]);

        Carte::create($request->all());

        return redirect()->route('cartes.index');
    }

    public function show(Carte $carte)
    {
        $carte->load('stagiaire');

        return view('cartes.show', compact('carte'));
    }

    public function edit(Carte $carte)
    {
        $stagiaires = Stagiaire::all();

        return view('cartes.edit', compact('carte', 'stagiaires'));
    }

    public function update(Request $request, Carte $carte)
    {
        $request->validate([
            'numero_carte' => 'required|string|max:100',
            'date_expiration' => 'required|date',
            'stagiaire_id' => 'required|exists:stagiaires,id|unique:cartes,stagiaire_id,' . $carte->id,
        ]);

        $carte->update($request->all());

        return redirect()->route('cartes.index');
    }

    public function destroy(Carte $carte)
    {
        $carte->delete();

        return redirect()->route('cartes.index');
    }
}
