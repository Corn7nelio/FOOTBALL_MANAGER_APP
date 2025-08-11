@extends('layout.base')

@section('content')
    <h1>Détails de l'équipe</h1>
    <p><b>Nom :</b> {{ $equipe->name }}</p>
    @if ($equipe->logo)
        <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo de l'équipe" style="width: 80px; height: 80px;">
    @else
        <img src="{{ asset('images/default-avatar.png') }}" alt="Photo de profil par défaut" style="width: 80px; height: 80px; border-radius: 50%;">
    @endif
    
@endsection