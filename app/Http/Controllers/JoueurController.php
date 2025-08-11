<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoueurRequest;
use App\Models\Equipe;
use App\Models\Joueur;
use Illuminate\Http\Request;

class JoueurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipes = Equipe::all();
        $joueurs = Joueur::all();
        return view('joueurs.index', ['joueurs' => $joueurs], ['equipes' => $equipes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipes = Equipe::all();
        return view('joueurs.create', compact('equipes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JoueurRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('photo_images', 'public');
        }
        Joueur::create([
            'nom' => $request->nom,
            'age' => $request->age,
            'taille' => $request->taille,
            'poids' => $request->poids,
            'photo' => $imagePath,
            'equipe_id' => $request->equipe_id
        ]);

        return redirect()->route('joueurs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $joueur = Joueur::where('id', $id)->first();
        return view('joueurs.show', ['joueur' => $joueur]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $joueur = Joueur::find($id);
        $equipes = Equipe::all();
        return view('joueurs.edit', compact('joueur', 'equipes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JoueurRequest $request, string $id)
    {
        $imagePath = null;
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('photo_images', 'public');
        }
        Joueur::find($id)->update([
            'nom' => $request->nom,
            'age' => $request->age,
            'taille' => $request->taille,
            'poids' => $request->poids,
            'photo' => $imagePath,
            'equipe_id' => $request->equipe_id
        ]);

        return redirect()->route('joueurs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Joueur::find($id)->delete();
        return redirect()->route('joueurs.index');
    }
}
