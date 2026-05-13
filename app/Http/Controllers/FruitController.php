<?php

namespace App\Http\Controllers;
use App\Models\Fruit;
use Illuminate\Http\Request;

class FruitController extends Controller
{
    public function index(){
        $fruits = Fruit::all();
        return view('fruits.index', compact('fruits'));
    }

    public function create(){
        return view('fruits.create');
    }

    public function store(Request $request){
        $request -> validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kilo' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required',
        ]);

        Fruit::create($request->only([
            'fruit_name',
            'category',
            'price_per_kilo',
            'stock',
            'description',
            'availability',
        ]));

        return redirect()->route('fruits.index')->with('success', 'Fruit added successfully');
    }

    public function show(Fruit $fruit){
        return view('fruits.show', compact('fruit'));
    }

    public function edit(Fruit $fruit){
        return view('fruits.show', compact('fruit'));
    }

    public function update(Request $request, Fruit $fruit){
        $request->validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kilo' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required',
        ]);

        Fruit::update(request()->only([
            'fruit_name',
            'category',
            'price_per_kilo',
            'stock',
            'description',
            'availability',
        ]));
    }

    public function destroy(Fruit $fruit){
        $fruit->delete();
        return redirect()->route('fruits.index')->with('success', 'Fruit deleted successfully');
    }
}
