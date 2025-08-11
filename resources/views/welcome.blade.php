@extends('layout.base')

@section('content')
    <style>
        body {
            background: url("{{ asset('images/t3.jpg') }}") no-repeat;
            background-size: cover;
        }

        h1 {
            color: #fff; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>

    <header class="header">
        <div class="logo"><strong>FOOTMASTER</strong></div>
        <nav class="nav-links">
            <a href="{{ route('matchs.index') }}">Liste des matchs</a>
            <a href="{{ route('login') }}" class="btn-login">Se connecter</a>
        </nav>
    </header>

    <main class="main-content">
        <div class="bienvenu">
            <h1>Bienvenu chez vous !! <br> FOOTMASTER, le score à la une.</h1> <br />
        </div>
        {{-- <p class="subtitle">Parcourez la liste de toutes les équipes du championnat de<br>
            Le nom d'un championnat fictif</p> --}}

        <section class="team-grid">
            @foreach (range(1, 8) as $index)
                <div class="team-card">
                    <img src="{{ $index % 2 == 0 ? asset('images/real.png') : asset('images/barca.png') }}"
                        alt="Logo équipe">
                    <h3>{{ $index % 2 == 0 ? 'Real Madrid' : 'FC Barcelone' }}</h3>
                    <p>Année de création : 2015</p>
                    <p>Nombre de joueurs : 22 joueurs</p>
                </div>
            @endforeach
        </section>
    </main>
@endsection
