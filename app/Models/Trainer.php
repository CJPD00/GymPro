<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;
    protected $table = 'trainer';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'specialty',
        'photo_url',
        'status',
        'salary'
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'trainer_id');
    }
}
