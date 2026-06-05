<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as FacadesDB;

class BookshelfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FacadesDB::table('bookshelf')->insert([
            [
                'id' => 1,
                'code' => 'A1',
                'name' => 'Programming'
            ],

            [
                'id' => 2,
                'code' => 'A2',
                'name' => 'Manga'
            ],

            [
                'id' => 3,
                'code' => 'A3',
                'name' => 'Novel'
            ],

            [
                'id' => 4,
                'code' => 'A4',
                'name' => 'Sains'
            ],
        ]);
    }
}
