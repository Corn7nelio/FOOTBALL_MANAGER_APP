@extends('layout.base')

@section('content')

    <h1>Créer une équipe</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipes.store') }}" method="post">
        @csrf
        <label for="name">Nom de l'équipe: </label>
        <input type="text" name="name" id="name"> <br /><br />

        <label for="logo">Logo de l'équipe: </label>
        <input type="file" name="logo" id="logo"><br /><br />

        <button type="submit"> Créer une équipe </button>
    </form>

    <a href="{{ route('equipes.index') }}">Liste des équipes</a>

@endsection
