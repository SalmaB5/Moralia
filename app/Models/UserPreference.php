<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'selected_categories',
    'selected_genres',
    'selected_vibes'
];

protected $casts = [
    'selected_categories' => 'array',
    'selected_genres' => 'array',
    'selected_vibes' => 'array'
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}