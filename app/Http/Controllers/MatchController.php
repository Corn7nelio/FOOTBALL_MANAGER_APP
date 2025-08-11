<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatchRequest;
use App\Models\Equipe as ModelsEquipe;
use App\Models\Matchs;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matchs = Matchs::all();
        return view('matchs.index', ['matchs' => $matchs]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipes = ModelsEquipe::all();
        return view('matchs.create', compact('equipes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MatchRequest $request)
    {
        Matchs::create([
            'date' => $request->date,
            'lieu' => $request->lieu,
            'equipe_a_id' => $request->equipe_a_id,
            'equipe_b_id' => $request->equipe_b_id,
            'score_a' => $request->score_a,
            'score_b' => $request->score_b,
            'statut' => $request->statut
        ]);
        return redirect()->route('matchs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $match = Matchs::find($id);
        return view('matchs.show', ['match' => $match]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $match = Matchs::find($id);
        $equipes = modelsEquipe::all();
        return view('matchs.edit', compact('match', 'equipes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Matchs::find($id)->update([
            'date' => $request->date,
            'lieu' => $request->lieu,
            'equipe_a_id' => $request->equipe_a_id,
            'equipe_b_id' => $request->equipe_b_id,
            'score_a' => $request->score_a,
            'score_b' => $request->score_b,
            'statut' => $request->statut
        ]);
        return redirect()->route('matchs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Matchs::find($id)->delete();
        return redirect()->route('matchs.index');
    }
}
