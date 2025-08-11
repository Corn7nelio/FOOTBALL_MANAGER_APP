@extends('layout.base')

@section('content')

    <h1>Modifier un but</h1>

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

    <form action="{{ route('buts.update', $but->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <select id="joueur_id" name="joueur_id" required>
            <option value="">Sélectionner le buteur : </option>
            @foreach ($joueurs as $joueur)
                <option value="{{ $joueur->id }}">{{ $joueur->name }}</option>
            @endforeach
        </select> <br /><br />

        <select id="match_id" name="match_id" required>
            <option value="">Sélectionner le match : </option>
            @foreach ($matchs as $match)
                <option value="{{ $match->id }}">{{ $match->name }}</option>
            @endforeach
        </select> <br /><br />

        <label for="minute">Minute : </label>
        <input type="number" name="minute" id="minute"><br /><br />

        <label for="seconde">Seconde : </label>
        <input type="number" name="seconde" id="seconde"><br /><br />

        <button type="submit"> Mettre à jour </button>
    </form>

@endsection

