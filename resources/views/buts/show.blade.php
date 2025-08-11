@extends('layout.base')

@section('content')
    <h1>Détails du but</h1>
    <p><b>Le buteur : </b> {{ $but->joueur_id }}<br /><br />
    <p><b>Le match : </b> {{ $but->match_id }}<br /><br />
    <p><b>Minute : </b> {{ $but->minute }}</p><br /><br />
    <p><b>Seconde : </b> {{ $but->seconde }}</p><br /><br />
@endsection


