<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class TestModelController extends Controller
{
    //
    public function index()
    {
        return view('test');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $car = new Car;
        $car->name = $request->input('name');
        $car->color = $request->input('color');
        $car->model = $request->input('model');
        $car->save();

        return redirect()->route('test.index');
    }

    public function show($id) {}
}
