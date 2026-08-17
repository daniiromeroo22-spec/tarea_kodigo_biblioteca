<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Book::all()], 200);
    }

    public function show(string $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        return response()->json(['data' => $book], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validado = $request->validate([
            'titulo' => 'required|string|max:150',
            'autor' => 'required|string|max:150',
            'isbn' => 'nullable|string|max:50',
            'cantidad' => 'required|integer|min:0',
        ]);

        $book = Book::create($validado);

        return response()->json([
            'message' => 'Libro creado exitosamente',
            'data' => $book,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $validado = $request->validate([
            'titulo' => 'sometimes|required|string|max:150',
            'autor' => 'sometimes|required|string|max:150',
            'isbn' => 'nullable|string|max:50',
            'cantidad' => 'sometimes|required|integer|min:0',
        ]);

        $book->update($validado);

        return response()->json([
            'message' => 'Libro actualizado exitosamente',
            'data' => $book,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $book->delete();

        return response()->json(['message' => 'Libro eliminado exitosamente'], 200);
    }
}