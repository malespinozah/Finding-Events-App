<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'city_id',
        'event_name',
        'event_description',
        'event_date',
        'event_time',
        'event_price',
        'event_address',
        'user_id'
    ];

    // Relación: un evento pertenece a una ciudad
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}
}