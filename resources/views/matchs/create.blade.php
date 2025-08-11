@extends('layout.base')

@section('content')


    <style>
        body {
            background: url("{{ asset('images/t3.jpg') }}") no-repeat;
            background-size: cover;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: #0417c0;
            margin-bottom: 20px;
        }

        /* Message d'erreur */
        .alert {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Formulaire global */
        form {
            max-width: 500px;
            /* background: #fff; */
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            margin: 0 auto;
            padding: 25px;
            border-radius: 15px;
            border:5px solid #0417c0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        /* Labels */
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        /* Inputs et selects */
        input[type="date"],
        input[type="text"],
        input[type="number"],
        select {
            width: 90%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.95rem;
            margin-bottom: 15px;
            transition: border-color 0.2s ease;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2d89ef;
            box-shadow: 0 0 5px rgba(45, 137, 239, 0.3);
        }

        /* Bouton */
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #0417c0;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background: #000000;
        }
    </style>

    <h1>Créer un match</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matchs.store') }}" method="post">
        @csrf
        <label for="date">Date du match : </label>
        <input type="date" name="date" id="date"> <br /><br />

        <label for="address">Lieu du match : </label>
        <input type="text" name="lieu" id="lieu"> <br /><br />

        <select id="equipe_a_id" name="equipe_a_id" required>
            <option value="">Sélectionné la première équipe : </option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}">{{ $equipe->name }}</option>
            @endforeach
        </select> <br /><br />

        <select id="equipe_b_id" name="equipe_b_id" required>
            <option value="">Sélectionné la deuxième équipe : </option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}">{{ $equipe->name }}</option>
            @endforeach
        </select> <br /><br />

        <label for="score">Score de la première équipe : </label>
        <input type="number" name="score_a" id="score_a"><br /><br />

        <label for="score">Score du deuxième équipe : </label>
        <input type="number" name="score_b" id="score_b"><br /><br />

        <label for="statut">Statut du match : </label>
        <select name="statut" id="statut">
            <option value="prévu" {{ old('statut', $match->statut ?? '') == 'prévu' ? 'selected' : '' }}>Prévu</option>
            <option value="en cours" {{ old('statut', $match->statut ?? '') == 'en cours' ? 'selected' : '' }}>En cours
            </option>
            <option value="terminé" {{ old('statut', $match->statut ?? '') == 'terminé' ? 'selected' : '' }}>Terminé
            </option>
        </select><br /><br />

        <button type="submit"> Créer un match </button>
    </form>

    <br /><br />

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('matchs.index') }}" style="color:#fff ; font-weight:bold; font-size:25px; text-decoration:none"> LISTE DES MATCHS </a>
    </div>

     <br /><br />

@endsection
