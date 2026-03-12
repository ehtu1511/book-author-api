<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index():JsonResponse{
        return response()->json(
            Author::withCount('books')->latest()->paginate()
        );
    }
    public function store(StoreAuthorRequest $request):JsonResponse{
            $author = Author::create($request->validated());
            return response()->json([
                'message'=>'Author created successfully',
                'data'=>$author,
            ],201);
    }

    public function show(Author $author): JsonResponse
    {
        return response()->json($author->load('books'));
    }

    public function update(UpdateAuthorRequest $request, Author $author):JsonResponse{
        $author->update($request->validated());

        return response()->json([
            'message'=> 'Author updated successfully',
            'data'=> $author->fresh()
        ],200);
    }

    public function destroy(Author $author):JsonResponse{
        $author->delete();
        return response()->json([
            'message'=>' Author deleted successfully',
        ],200);

    }
}
