<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipeRequest;
use App\Models\Equipe;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipes = Equipe::all();
        return view('equipes.index', ['equipes' => $equipes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('equipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EquipeRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('logo')) {
           $imagePath = $request->file('logo')->store('logo_images', 'public');
        }
        Equipe::create([
            'name' => $request->name,
            'logo' => $imagePath,
        ]);

        return redirect()->route('equipes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.show', ['equipe' => $equipe]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.edit', ['equipe' => $equipe]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EquipeRequest $request, string $id)
    {
        $imagePath = null;
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo')->store('logo_images', 'public');
        }
        Equipe::find($id)->update([
            'name' => $request->name,
            'logo' => $imagePath,
        ]);

        return redirect()->route('equipes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $equipe = Equipe::where('id', $id);
        $equipe->delete();
        return redirect()->route('equipes.index');
    }
}
