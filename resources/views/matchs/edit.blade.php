@extends('layout.base')

@section('content')

    <h1>Modifier un match</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <form action="{{ route('matchs.update', $match->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="date">Date du match : </label>
        <input type="date" name="date" id="date" value="{{ old('date', $match->date) }}"> <br /><br />

        <label for="lieu">Lieu du match : </label>
        <input type="text" name="lieu" id="lieu" value="{{ old('lieu', $match->lieu) }}"> <br /><br />

        <select id="equipe_a_id" name="equipe_a_id" required>
            <option value="">Sélectionner la première équipe :</option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}" {{ $match->equipe_a_id == $equipe->id ? 'selected' : '' }}>{{ $equipe->name }}</option>
            @endforeach
        </select> <br /><br />

        <select id="equipe_b_id" name="equipe_b_id" required>
            <option value="">Sélectionner la deuxième équipe :</option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}" {{ $match->equipe_b_id == $equipe->id ? 'selected' : '' }}>{{ $equipe->name }}</option>
            @endforeach
        </select> <br /><br />

        <label for="score_a">Score de la première équipe : </label>
        <input type="number" name="score_a" id="score_a" value="{{ old('score_a', $match->score_a) }}"><br /><br />

        <label for="score_b">Score du deuxième équipe : </label>
        <input type="number" name="score_b" id="score_b" value="{{ old('score_b', $match->score_b) }}"><br /><br />

        <label for="statut">Statut du match : </label>
        <select name="statut" id="statut">
            <option value="prévu" {{ old('statut', $match->statut ?? '') == 'prévu' ? 'selected' : '' }}>Prévu</option>
            <option value="en cours" {{ old('statut', $match->statut ?? '') == 'en cours' ? 'selected' : '' }}>En cours
            </option>
            <option value="terminé" {{ old('statut', $match->statut ?? '') == 'terminé' ? 'selected' : '' }}>Terminé
            </option>
        </select><br /><br />

        <button type="submit"> Mettre à jour </button>
    </form>

@endsection

