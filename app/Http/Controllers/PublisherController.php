<?php

namespace App\Http\Controllers;

use App\Repositories\PublisherRepository;
use App\Repositories\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PublisherController extends Controller
{
    private PublisherRepository $repo;
    private BookRepository $bookRepo;

    public function __construct()
    {
        $this->repo     = new PublisherRepository();
        $this->bookRepo = new BookRepository();
    }

    public function index(): JsonResponse
    {
        return response()->json($this->repo->getAll());
    }

    public function show(int $id): JsonResponse
    {
        $publisher = $this->repo->find($id);
        if (!$publisher) {
            return response()->json(['error' => 'Nem található'], 404);
        }
        return response()->json($publisher);
    }

    public function books(int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }
        return response()->json($this->bookRepo->getBooksByPublisher($id));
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

        foreach ($this->bookRepo->getBooksByPublisher($id) as $book) {
            $this->bookRepo->delete($book['id']);
        }

        $this->repo->delete($id);
        return response()->json(null, 204);
    }
}
