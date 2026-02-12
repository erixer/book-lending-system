<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'publication_year',
        'description',
        'stock',
        'cover_image',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
