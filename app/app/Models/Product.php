<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Define the fields that can be mass-assigned
    protected $fillable = [
        'name', 'category', 'price', 'description', 'contact_email', 'whatsapp', 'image', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function interestedUsers()
    {
        return $this->belongsToMany(User::class, 'interested_items')
            ->withTimestamps();
    }
}
