@extends('layout.base')

@section('content')
    <h1>Liste des buts</h1>

    @auth
        <a href="{{ route('buts.create') }}">
            Créer un but
        </a>
    @endauth

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    @foreach ($buts as $but)
        <p>
            <b>Le buteur : </b> {{ $but->joueur_id }}<br />
            <b>Le match : </b> {{ $but->match_id }}<br />
            <b>Minute : </b> {{ $but->minute }}<br />
            <b>Seconde : </b> {{ $but->seconde }}<br />

            <a href="{{ route('buts.show', $match->id) }}">
                Détails
            </a> |
            <a href="{{ route('buts.edit', $match->id) }}">
                Modifier
            </a> |
        <form action="{{ route('buts.destroy', $match->id) }}" method="post"
            onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce but ? Cette action sera irréversible !')">
            @csrf

            @method('DELETE')
            <button type="submit">
                Supprimer
            </button>
        </form>
        </p>
    @endforeach
@endsection


