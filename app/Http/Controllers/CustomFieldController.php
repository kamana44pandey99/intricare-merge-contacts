<?php

namespace App\Http\Controllers;

use App\Models\CustomField;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    public function index()
    {
        $fields = CustomField::all();
        return view('custom_fields.index', compact('fields'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:custom_fields,name',
            'type' => 'required'
        ]);

        CustomField::create($request->all());

        return response()->json(['message' => 'Custom field created successfully!']);
    }

    public function destroy($id)
    {
        CustomField::destroy($id);
        return response()->json(['message' => 'Field deleted successfully!']);
    }
}
