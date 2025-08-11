@extends('layout.base')

@section('content')

    <h1>Créer un but</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buts.store') }}" method="post">
        @csrf
        <select id="joueur_id" name="joueur_id" required>
            <option value="">Sélectionner le buteur : </option>
            @foreach ($joueurs as $joueur)
                <option value="{{ $joueur->id }}">{{ $joueur->nom }}</option>
            @endforeach
        </select> <br /><br />

        <select id="match_id" name="match_id" required>
            <option value="">Sélectionner le match : </option>
            @foreach ($matchs as $match)
                <option value="{{ $match->id }}">{{ $match->id }}</option>
            @endforeach
        </select> <br /><br />

        <label for="minute">Minute : </label>
        <input type="number" name="minute" id="minute"><br /><br />

        <label for="seconde">Seconde : </label>
        <input type="number" name="seconde" id="seconde"><br /><br />

        <button type="submit"> Créer un but </button>
    </form>

@endsection
