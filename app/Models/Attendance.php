<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = ['company_id', 'user_id', 'date', 'clock_in', 'clock_out', 'total_hours'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
