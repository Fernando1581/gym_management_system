<?php

namespace App\Http\Controllers;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller {
    public function index() {
        $trainers = Trainer::orderBy('created_at', 'desc')->paginate(10);
        return view('trainers', compact('trainers'));
    }
    public function create() {
        return view('trainers.create');
    }

    public function store(Request $request) {
        Trainer::create($request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'required|email|unique:trainers',
            'specialty' => 'required|string'
        ]));
        return redirect()->route('trainers.index');
    }

    public function destroy(Trainer $trainer) {
        $trainer->delete();
        return back();
    }

    public function edit($id) {
        $trainer = Trainer::findOrFail($id);
        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, $id) {
        $trainer = Trainer::findOrFail($id);
        $trainer->update($request->all());
        return redirect()->route('trainers.index')->with('success', 'Trainer updated!');
    }
}