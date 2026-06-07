<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class BookRepository extends BaseRepository
{
    protected string $tableName = 'books';

    protected function select(): string
    {
        return "
            SELECT
                books.id,
                books.name,
                books.isbn,
                books.price,
                books.description,
                books.cover_url,
                books.ratings,

                authors.id   AS author_id,
                authors.name AS author,

                publishers.id   AS publisher_id,
                publishers.name AS publisher,

                categories.id   AS category_id,
                categories.name AS category

            FROM books
            JOIN authors    ON authors.id    = books.author_id
            JOIN publishers ON publishers.id = books.publisher_id
            JOIN categories ON categories.id = books.category_id
        ";
    }

    public function create(array $data): ?int
    {
        if (!isset($data['author_id'], $data['publisher_id'], $data['category_id'])) {
            throw new \Exception("BookRepository error: author_id, publisher_id, category_id are required.");
        }
        return parent::create($data);
    }

    public function getAll(): array
    {
        $rows = DB::select($this->select() . " ORDER BY books.name");
        return array_map(fn($r) => (array) $r, $rows);
    }

    public function find(int $id): ?array
    {
        $rows = DB::select($this->select() . " WHERE books.id = ?", [$id]);
        return $rows ? (array) $rows[0] : null;
    }

    public function getBooksByCategory(int $categoryId): array
    {
        $rows = DB::select($this->select() . " WHERE categories.id = ?", [$categoryId]);
        return array_map(fn($r) => (array) $r, $rows);
    }

    public function getBooksByAuthor(int $authorId): array
    {
        $rows = DB::select($this->select() . " WHERE authors.id = ?", [$authorId]);
        return array_map(fn($r) => (array) $r, $rows);
    }

    public function getBooksByPublisher(int $publisherId): array
    {
        $rows = DB::select($this->select() . " WHERE publishers.id = ?", [$publisherId]);
        return array_map(fn($r) => (array) $r, $rows);
    }
}
