@extends('layouts.app')
@section('title', 'Catalogue de livres')
@section('content')
    <section class="panel list">
        <h1>Catalogue des livres</h1>
        <table> 
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Prix</th>
                    <th>Disponible</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ number_format($book->price, 2, ',', ' ') }} MAD</td>
                        <td>{{ $book->available ? 'Oui' : 'Non' }}</td>
                        <td class="actions">
                            <a href="{{ route('books.show', $book) }}">Voir</a>
                            <a href="{{ route('books.edit', $book) }}">Modifier</a>
                            <form class="inline" method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Le catalogue est vide.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
