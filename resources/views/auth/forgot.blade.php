@extends('layout.base')
@section('content')
    <h2>Mot de passe oublié</h2>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>Email :</label>
        <input type="email" name="email" required>
        <br>
        <button type="submit">Envoyer le lien de réinitialisation</button>
    </form>
    @if (session('status'))
        <p style="color:green;">{{ session('status') }}</p>
    @endif
@endsection
