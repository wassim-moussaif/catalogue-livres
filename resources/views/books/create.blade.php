@extends('layouts.app')
@section('title', 'Ajouter un livre')
@section('content')
<section class="panel">
    <h1>Ajouter un livre</h1>
    <form method="POST" action="{{ route('books.store') }}" novalidate>
        @csrf
        @include('books._form')
        <div class="actions">
            <button type="submit">Enregistrer</button>
            <a href="{{ route('books.index') }}">Annuler</a>
        </div>
    </form> 
</section>
@endsection