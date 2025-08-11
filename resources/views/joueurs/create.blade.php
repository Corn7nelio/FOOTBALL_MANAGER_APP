@extends('layout.base')

@section('content')

    <h1>Créer un Joueur</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('joueurs.store') }}" method="post">
        @csrf
        <label for="name">Nom du joueur : </label>
        <input type="text" name="nom" id="name"><br /><br />

        <label for="age">Age du joueur : </label>
        <input type="number" name="age" id="age"><br /><br />

        <label for="length">Taille du joueur : </label>
        <input type="number" name="taille" id="taille"><br /><br />

        <label for="weight">Poids du joueur : </label>
        <input type="number" name="poids" id="poids"><br /><br />

        <label for="photo">Photo du joueur : </label>
        <input type="file" name="photo" id="photo"><br /><br />

        <select id="equipe_id" name="equipe_id" required>
            <option value="">Sélectionné une équipe</option>
            @foreach ($equipes as $equipe)
                <option value="{{ $equipe->id }}">{{ $equipe->name }}</option>
            @endforeach
        </select><br /><br />

        <button type="submit"> Créer un joueur </button>
    </form>

@endsection
