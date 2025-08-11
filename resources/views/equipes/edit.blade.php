@extends('layout.base')

@section('content')

    <h1>Modifier une équipe</h1>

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

    <form action="{{ route('equipes.update', $equipe->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label for="name">Nom de l'équipe: </label>
        <input type="text" name="name" id="name" value="{{ old('name', $equipe->name) }}">

        <label for="logo">Logo de l'équipe: </label>
        <input type="file" name="logo" id="logo">

        <button type="submit"> Mettre à jour </button>
    </form>

@endsection

