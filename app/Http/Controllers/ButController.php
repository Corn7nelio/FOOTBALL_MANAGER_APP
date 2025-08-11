<?php

namespace App\Http\Controllers;

use App\Http\Requests\ButRequest;
use App\Models\But;
use App\Models\Joueur;
use App\Models\Matchs;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Match_;

class ButController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buts = But::all();
        return view('buts.index', ['buts' => $buts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $joueurs = Joueur::all();
        $matchs = Matchs::all();
        return view('buts.create', compact('joueurs','matchs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ButRequest $request)
    {
        $but = $request->validated();
        But::create([
            'joueur_id' => $but['joueur_id'],
            'match_id' => $but['match_id'],
            'minute' => $but['minute'],
            'seconde' => $but['seconde'],
        ])->save();

        return redirect()->route('buts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $but = But::find($id);
        return view('buts.show', ['but' => $but]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $but = But::find($id);
        return view('buts.edit', ['but' => $but]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        But::find($id)->update([
            'joueur_id' => $request->id,
            'match_id' => $request->match,
            'minute' => $request->minute,
            'seconde' => $request->seconde,
        ]);
        return redirect()->route('buts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        But::find($id)->delete();
        return redirect()->route('buts.index');
    }
}
