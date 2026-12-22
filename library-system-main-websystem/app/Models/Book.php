<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function isBorrowed(): bool
    {
        return $this->borrowed_by !== null;
    }
}
