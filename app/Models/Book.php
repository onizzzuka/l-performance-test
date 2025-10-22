<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model {

    use HasFactory;

    public $timestamps = FALSE;

    public function notification(): BelongsTo {
        return $this->belongsTo(Author::class, 'author_id');
    }
}
