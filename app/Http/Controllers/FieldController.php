<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\FieldLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $field = Field::where('farmer_id', $user->id)->get();
        return response()->json([
            'data' => $field
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $val = $request->validate([
            'type' => 'required|in:planting,harvest',
            'date' => 'required|date_format:Y-m-d',
            'note' => 'required|string'
        ]);
        $field = Field::find($id);
        if ($val['type'] == 'planting') {
            $field->update([
                'planted_at' => $val['date'],
            ]);
            $fieldLog = FieldLogs::create([
                'field_id' => $field->id,
                'note' => $val['note']
            ]);
        } else if ($val['type'] == 'harvest') {
            $field->update([
                'harvested_at' => $val['date'],
            ]);
            $fieldLog = FieldLogs::create([
                'field_id' => $field->id,
                'note' => $val['note']
            ]);
        }
        return response()->json([
            "message" => "Activity updated successfully"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $field = Field::find($id);
        if (!$field) {
            return response()->json([
                "message" => "Field not found"
            ], 404);
        }
        return response()->json([
            'data' => $field
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Field $field)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Field $field)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Field $field)
    {
        //
    }
}
