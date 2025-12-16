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
        'isbn',
        'published_year',
        'category',
        'description',
        'cover_image',
        'status',
    ];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function currentBorrow()
    {
        return $this->hasOne(Borrow::class)->where('status', 'approved')->whereNull('returned_at');
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }
}
