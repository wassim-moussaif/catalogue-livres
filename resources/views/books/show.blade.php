@extends('layouts.app')
@section('title', $book->title)
@section('content')
<section class="panel">
    <h1>Détails du livre</h1>
    <div class="book-details">
        <p><strong>Titre:</strong> {{ $book->title }}</p>
        <p><strong>Auteur:</strong> {{ $book->author }}</p>
        <p><strong>Prix:</strong> {{ $book->price }} MAD</p>
        <p> Disponible: {{ $book->available ? 'Disponible' : ' Indisponible' }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('books.edit', $book) }}" class="button">Modifier</a>
        <a href="{{ route('books.index') }}" class="button secondary">Retour au catalogue</a>
    </div>
</section>
@endsection