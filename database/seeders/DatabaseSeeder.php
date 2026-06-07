<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Authors
        $authorId = DB::table('authors')->insertGetId(['name' => 'J.K. Rowling', 'created_at' => now(), 'updated_at' => now()]);
        $author2  = DB::table('authors')->insertGetId(['name' => 'George Orwell', 'created_at' => now(), 'updated_at' => now()]);

        // Publishers
        $pubId  = DB::table('publishers')->insertGetId(['name' => 'Bloomsbury', 'created_at' => now(), 'updated_at' => now()]);
        $pubId2 = DB::table('publishers')->insertGetId(['name' => 'Secker & Warburg', 'created_at' => now(), 'updated_at' => now()]);

        // Categories
        $catId  = DB::table('categories')->insertGetId(['name' => 'Fantasy', 'created_at' => now(), 'updated_at' => now()]);
        $catId2 = DB::table('categories')->insertGetId(['name' => 'Dystopia', 'created_at' => now(), 'updated_at' => now()]);

        // Books
        DB::table('books')->insert([
            [
                'name'         => 'Harry Potter and the Philosopher\'s Stone',
                'isbn'         => '978-0-7475-3269-9',
                'price'        => 3990,
                'description'  => 'Az első Harry Potter könyv.',
                'cover_url'    => '',
                'ratings'      => 4.8,
                'author_id'    => $authorId,
                'publisher_id' => $pubId,
                'category_id'  => $catId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'name'         => '1984',
                'isbn'         => '978-0-451-52493-5',
                'price'        => 2990,
                'description'  => 'Orwell disztópiája.',
                'cover_url'    => '',
                'ratings'      => 4.9,
                'author_id'    => $author2,
                'publisher_id' => $pubId2,
                'category_id'  => $catId2,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
