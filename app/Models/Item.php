<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'location_id', 
        'title', 'description', 'type', 'status', 'date', 'image'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}
