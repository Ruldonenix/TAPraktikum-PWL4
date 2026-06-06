<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Pemrograman Laravel',
                'author' => 'Lalan Jaelani, S.T,.M.T',
                'year' => 2026,
                'publisher' => 'Informatika Press',
                'city' => 'Cianjur',
                'bookshelf_id' => 1,
                'cover' => 'laravel.jpg',
            ],
            [
                'title' => 'Attack on Titan Vol.5',
                'author' => 'Hajime Isayama',
                'year' => 2009,
                'publisher' => 'Kodansha',
                'city' => 'Tokyo',
                'bookshelf_id' => 2,
                'cover' => 'aot5.jpg',
            ],
            [
                'title' => 'Sakamoto Days Vol.6',
                'author' => 'Yuto Suzuki',
                'year' => 2020,
                'publisher' => 'Shueisha',
                'city' => 'Tokyo',
                'bookshelf_id' => 2,
                'cover' => 'sakamoto6.jpg',
            ],
            [
                'title' => 'That Time I Got Reincarnated as a Slime Vol.10',
                'author' => 'Fuse',
                'year' => 2015,
                'publisher' => 'Kondansha',
                'city' => 'Tokyo',
                'bookshelf_id' => 3,
                'cover' => 'tensura10.jpg',
            ],
            [
                'title' => 'The Eminance in Shadow Vol.7',
                'author' => 'Daisuke Aizawa',
                'year' => 2018,
                'publisher' => 'Yen Press',
                'city' => 'New York',
                'bookshelf_id' => 3,
                'cover' => 'shadow7.jpg',
            ],
        ]);
    }
}
