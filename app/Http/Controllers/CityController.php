<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
    // Mostrar todas las ciudades
    public function index()
    {
        $cities = City::all();
        return view('cities.index', compact('cities'));
    }

    // Mostrar eventos de una ciudad específica
    public function show(Request $request, City $city)
    {
        $query = $city->events()->with('user')->orderBy('event_date');

        // Filtrar por mes si se pasa como parámetro
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('event_date', $request->month);
        }

        $events = $query->get();

        return view('cities.show', compact('city', 'events'));
    }
}
