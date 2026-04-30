<?php

namespace App\Http\Controllers;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller {
    public function index() {
        $equipments = Equipment::orderBy('created_at', 'desc')->paginate(5);
        return view('equipments', compact('equipments'));
    }

    public function create() {
        return view('equipments.create');
    }

    public function store(Request $request) {
        Equipment::create($request->validate([
            'name' => 'required|string',
            'amount' => 'required|integer',
            'date_added' => 'required|date'
        ]));
        return redirect()->route('equipments.index');
    }

    public function destroy(Equipment $equipment) {
        $equipment->delete();
        return back();
    }

    public function edit($id) {
        $equipment = Equipment::findOrFail($id);
        return view('equipments.edit', compact('equipment'));
    }

    public function update(Request $request, $id) {
        $equipment = Equipment::findOrFail($id);
        $equipment->update($request->all());
        return redirect()->route('equipments.index')->with('success', 'Equipment updated!');
    }
}