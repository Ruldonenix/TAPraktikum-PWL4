<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookDetail extends Model
{
    protected $table = 'detail_buku';

    protected $primaryKey = 'id';


    public function book()
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }    
}
