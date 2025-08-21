<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'specialization', 'phone', 'email'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
