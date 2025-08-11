@extends('layout.base')

@section('content')

    <h1>Modifier un joueur</h1>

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

    <form action="{{ route('joueurs.update', $joueur->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nom">Nom du joueur : </label>
        <input type="text" name="nom" id="nom" value="{{ old('nom', $joueur->nom) }}">

        <label for="age">Age du joueur : </label>
        <input type="number" name="age" id="age" value="{{ old('age', $joueur->age) }}">

        <label for="length">Taille du joueur : </label>
        <input type="number" name="taille" id="taille" value="{{ old('taille', $joueur->taille) }}">

        <label for="weight">Poids du joueur : </label>
        <input type="number" name="poids" id="poids" value="{{ old('poids', $joueur->poids) }}">

        <label for="photo">Photo du joueur : </label>
        <input type="file" name="photo" id="photo">

        <select id="equipe_id" name="equipe_id" required>
            <option value="">Sélectionner une équipe</option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}" {{ $joueur->equipe_id == $equipe->id ? 'selected' : '' }}>
                    {{ $equipe->nom }}</option>
            @endforeach
        </select>

        <button type="submit"> Mettre à jour </button>
    </form>

@endsection
