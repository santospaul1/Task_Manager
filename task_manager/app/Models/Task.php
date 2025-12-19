<?php

namespace App\Models; // ✅ matches the folder app/Models

use Illuminate\Database\Eloquent\Model; // ✅ import the base Eloquent model
use App\Models\User; // ✅ import User model if it's also in App\Models

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'user_id',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Filtering scopes
    public function scopeSearch($query, $term)
    {
        return $query->where('title', 'like', "%{$term}%");
    }
}
