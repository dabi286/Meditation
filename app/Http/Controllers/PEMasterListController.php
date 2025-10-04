<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\PEMasterList;

class PEMasterListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = PEMasterList::all();
        return response()->json(['data' => $items], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:pe_master_list,code',
            'description' => 'required|string|max:255',
            'level' => 'required|string|in:Main,Sub,Specific',
            'is_finding' => 'required|boolean',
            'parent' => 'nullable|string',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $item = PEMasterList::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'PE Master Item Created Successfully',
            'data' => $item
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = PEMasterList::find($id);

        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'PE Master Item Not Found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => "PE Master Item Found",
            'data' => $item
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = PEMasterList::find($id);

        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'PE Master Item Not Found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'sometimes|required|string|unique:pe_master_list,code,'.$id,
            'description' => 'sometimes|required|string|max:255',
            'level' => 'sometimes|required|string|in:Main,Sub,Specific',
            'is_finding' => 'sometimes|required|boolean',
            'parent' => 'nullable|string',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $item->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => "PE Master Item Updated Successfully",
            'data' => $item
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = PEMasterList::find($id);

        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'PE Master Item Not Found'
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => "PE Master Item Deleted Successfully",
            'data' => $item
        ], 200);
    }

    /**
     * Search for items by code or description.
     */
    public function search(Request $request) {
        $query = $request->get('query');

        if(!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Search Query is Required'
            ], 400);
        }

        $items = PEMasterList::where('code', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $items
        ], 200);
    }

    /**
     * Get all items with a specific parent code.
     */
    public function getChildItems(Request $request) {
        $parentCode = $request->get('parent');

        if(!$parentCode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parent Code is Required'
            ], 400);
        }

        $items = PEMasterList::where('parent', $parentCode)->get();

        return response()->json([
            'status' => 'success',
            'data' => $items
        ], 200);
    }

    /**
     * Get all main level items.
     */
    public function getMainItems() {
        $items = PEMasterList::where('level', 'Main')->get();

        return response()->json([
            'status' => 'success',
            'data' => $items
        ], 200);
    }
}
