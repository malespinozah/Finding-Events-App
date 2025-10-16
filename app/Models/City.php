<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['name'];

    // Relación: una ciudad tiene muchos eventos
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}