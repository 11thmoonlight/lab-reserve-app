<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        $labs = Lab::query()->latest()->paginate(15);

        return response()->json($labs);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:30'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $lab = Lab::query()->create($data);

        return response()->json($lab, 201);
    }

    public function show(Lab $lab)
    {
        return response()->json($lab);
    }

    public function update(Request $request, Lab $lab)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:2000'],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'status' => ['sometimes', 'nullable', 'in:active,inactive'],
        ]);

        $lab->update($data);

        return response()->json($lab);
    }

    public function destroy(Lab $lab)
    {
        $lab->delete();

        return response()->json([
            'message' => 'Deleted',
        ]);
    }
}
