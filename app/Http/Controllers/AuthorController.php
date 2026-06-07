<?php

namespace App\Http\Controllers;

use App\Repositories\AuthorRepository;
use App\Repositories\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthorController extends Controller
{
    private AuthorRepository $repo;
    private BookRepository $bookRepo;

    public function __construct()
    {
        $this->repo     = new AuthorRepository();
        $this->bookRepo = new BookRepository();
    }

    public function index(): JsonResponse
    {
        return response()->json($this->repo->getAll());
    }

    public function show(int $id): JsonResponse
    {
        $author = $this->repo->find($id);
        if (!$author) {
            return response()->json(['error' => 'Nem található'], 404);
        }
        return response()->json($author);
    }

    public function books(int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }
        return response()->json($this->bookRepo->getBooksByAuthor($id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $newId = $this->repo->create($data);
        return response()->json(['id' => $newId], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $updated = $this->repo->update($id, $data);
        return response()->json($updated, 202);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }

        // Kapcsolódó könyvek törlése
        foreach ($this->bookRepo->getBooksByAuthor($id) as $book) {
            $this->bookRepo->delete($book['id']);
        }

        $this->repo->delete($id);
        return response()->json(null, 204);
    }
}
