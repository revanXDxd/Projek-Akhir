<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['customer_name', 'customer_phone', 'court_id'];

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}