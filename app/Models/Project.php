<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'image', 'image_alt',
        'description', 'technologies', 'github_url', 'download_url',
    ];
}
