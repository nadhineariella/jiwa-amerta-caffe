<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Langganan extends Model
{
    use HasFactory;

    protected $table = 'langganan';

    protected $fillable = [
        'user_id',
        'status',
        'paket',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
