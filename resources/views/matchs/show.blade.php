@extends('layout.base')

@section('content')
    <style>
        body {
            background: url("{{ asset('images/t3.jpg') }}") no-repeat;
            background-size: cover;
        }

        /* Conteneur */
        .match-details {
            max-width: 600px;
            margin: 100px auto;
            background: #026b29ad;
            backdrop-filter: blur(5px);
            padding: 25px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-family: Arial, sans-serif;
        }

        /* Titre */
        .match-details h1 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #ffcc00;
            padding-bottom: 10px;
        }

        /* Lignes */
        .match-details p {
            margin: 12px 0;
            font-size: 1rem;
        }

        .match-details b {
            color: #ffcc00;
        }
    </style>

    <div class="match-details">
        <h1>Détails du match</h1>

        <p><b>Date du match :</b> {{ $match->date }}</p>
        <p><b>Lieu du match :</b> {{ $match->lieu }}</p>
        <p><b>Première équipe :</b> {{ $match->equipeA->name }}</p>
        <p><b>Deuxième équipe :</b> {{ $match->equipeB->name }}</p>
        <p><b>Score de la première équipe :</b> {{ $match->score_a }}</p>
        <p><b>Score du deuxième équipe :</b> {{ $match->score_b }}</p>
        <p><b>Statut du match :</b> {{ $match->statut }}</p>
    </div>
@endsection
