<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $fillable = [
        'author_id', 'title', 'isbn',
        'description', 'published_at', 'genre',
    ];

    protected $casts = ['published_at' => 'date'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
