<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'image', 'image_alt', 'body', 'quote', 'quote_translation'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}   