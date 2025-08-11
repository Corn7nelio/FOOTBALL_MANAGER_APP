@extends('layout.base')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .page-title {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .btn-create {
            display: inline-block;
            margin: 10px auto;
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .success-message {
            text-align: center;
            color: green;
            font-weight: bold;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .player-card {
            background: linear-gradient(135deg, #314755, #26a0da);
            color: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .player-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .player-card h2 {
            font-size: 18px;
            margin: 8px 0;
        }

        .player-card p {
            margin: 3px 0;
        }

        .card-actions {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .btn {
            padding: 5px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            text-align: center;
        }

        .btn-detail {
            background: #2196F3;
        }

        .btn-edit {
            background: #FFC107;
            color: black;
        }

        .btn-delete {
            background: #F44336;
        }
    </style>


    <h1 class="page-title">Liste des joueurs</h1>

    @auth
        <a href="{{ route('joueurs.create') }}" class="btn-create">
            Créer un joueur
        </a>
    @endauth

    @if ($message = Session::get('success'))
        <p class="success-message">
            {{ $message }}
        </p>
    @endif

    <div class="cards-container">
        @foreach ($joueurs as $joueur)
            <div class="player-card">
                @if ($joueur->photo)
                    <img src="{{ asset('storage/' . $joueur->photo) }}" alt="Photo du joueur" class="player-photo">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Photo du joueur" class="player-photo">
                @endif

                <h2>{{ strtoupper($joueur->nom) }}</h2>
                <p>Âge : <span>{{ $joueur->age }} ans</span></p>
                <p>Taille : <span>{{ $joueur->taille }} cm</span></p>
                <p>Poids : <span>{{ $joueur->poids }} kg</span></p>

                <div class="card-actions">
                    <a href="{{ route('joueurs.show', $joueur->id) }}" class="btn btn-detail">Détails</a>
                    <a href="{{ route('joueurs.edit', $joueur->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('joueurs.destroy', $joueur->id) }}" method="post"
                        onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce joueur ? Cette action sera irréversible !')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
