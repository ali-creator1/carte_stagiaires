<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use Hamcrest\Internal\SelfDescribingValue;
use Hamcrest\SelfDescribing;
use Illuminate\Http\Request;

class StagiaireController extends Controller
{
    public function index()
    {
        $stagiaires = Stagiaire::with('carte')->get();

        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        return view('stagiaires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
        ]);

        Stagiaire::create($request->all());

        return redirect()->route('stagiaires.index');
    }

    public function show($id)
    {
        $stagiaire = Stagiaire::with('carte')->findOrFail($id);

        return view('stagiaires.show', compact('stagiaire'));
    }

    public function edit($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);

        return view('stagiaires.edit', compact('stagiaire'));
    }  
    

    public function update(Request $request, $id)
    {
        $stagiaire = Stagiaire::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
        ]);

        $stagiaire->update($request->all());

        return redirect()->route('stagiaires.index');
    }

    public function destroy($id)
    {
        Stagiaire::destroy($id);

        return redirect()->route('stagiaires.index');
    }
}
