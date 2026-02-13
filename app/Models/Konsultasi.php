<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'pembimbing_id', 'pesan', 'status', 'balasan'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function pembimbing() {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }
}
