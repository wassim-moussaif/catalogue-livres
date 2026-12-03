<?php

namespace App\Http\Controllers\Api;
use App\Models\Book;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\BookResource;
use App\Http\Resources\Json\JsonResource;

final class BookController extends Controller
{
 public function index(Request $request): AnonymousResourceCollection
    {
        $sort = $request->query('sort', 'recent');
        $query = match ($sort) { 
            'title' => Book::query()->orderBy('title')->orderBy('id'),
            'recent' => Book::query()->orderByDesc('id'),
            default => abort(400, 'Le tri doit etre "title" ou "recent".'),
        };
        $books = $query->get();
        return BookResource::collection($books);
    }
    
    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }
}
 