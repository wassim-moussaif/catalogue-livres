@extends('layouts.app')
@section('title', 'Modifier un livre')
@section('content')
<section class="panel">
    <h1>Modifier un livre</h1>
    <form method="POST" action="{{ route('books.update', $book) }}" novalidate>
        @csrf
        @method('PATCH')
        @include('books._form')
        <div class="actions">
            <button type="submit">Enregistrer</button>
            <a href="{{ route('books.index') }}">Annuler</a>
        </div>
    </form>
</section>
@endsection