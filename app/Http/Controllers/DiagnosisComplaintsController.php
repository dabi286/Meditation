<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\DiagnosisComplaints;

class DiagnosisComplaintsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $examTypes = DiagnosisComplaints::all();
        return response()->json(['data' => $examTypes], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:diagnosis_complaints,code',
            'description' => 'required|string|max:255',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $examType = DiagnosisComplaints::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Exam Type Created Successfully',
            'data' => $examType
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $examType = DiagnosisComplaints::find($id);

        if(!$examType) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam Type Not Found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => "Exam Type Found",
            'data' => $examType
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $examType = DiagnosisComplaints::find($id);

        if(!$examType) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam Type Not Found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'sometimes|required|string|unique:diagnosis_complaints,code,'.$id,
            'description' => 'sometimes|required|string|max:255',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $examType->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => "Exam Type Updated Successfully",
            'data' => $examType
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $examType = DiagnosisComplaints::find($id);

        if(!$examType) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam Type Not Found'
            ], 404);
        }

        $examType->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Exam Type Deleted Successfully",
            'data' => $examType
        ], 200);
    }

    /**
     * Search for exam types by code or description.
     */
    public function search(Request $request) {
        $query = $request->get('query');

        if(!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Search Query is Required'
            ], 400);
        }

        $examTypes = DiagnosisComplaints::where('code', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $examTypes
        ], 200);
    }
}
