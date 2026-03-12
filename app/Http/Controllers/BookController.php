<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public function indexByAuthor(Author $author): JsonResponse
    {
        $books = $author->books()->paginate(10);
        return response()->json($books);
    }
    public function index(Request $request): JsonResponse
    {

        $books = Book::with('author')
            ->when($request->genre, fn($q) => $q->where('genre', $request->genre))
            ->when($request->author_id, fn($q) => $q->where('author_id', $request->author_id))
            ->latest()->paginate(10);


        return response()->json($books);
    }
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        return response()->json([
            'message' => 'Book created successfully',
            'data' => $book,
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json($book->load('author'));
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());

        return response()->json([
            'message' => 'Book updated successfully',
            'data' => $book->fresh(),
        ], 200);
    }

    public function destroy(Book $book): Jsonresponse
    {
        $book->delete();
        return response()->json([
            'message' => ' Book deleted successfully',
        ], 200);

    }
}
