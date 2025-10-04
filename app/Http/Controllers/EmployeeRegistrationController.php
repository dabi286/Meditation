<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\EmployeeRegistration;

class EmployeeRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = EmployeeRegistration::all();
        return response()->json(['data' => $employees], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Personal Information
            'id_no' => 'required|string|unique:employee_registration,id_no',
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',

            // Work Details
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',

            // Contact Information
            'contact_no' => 'nullable|string|max:50',
            'address' => 'nullable|string',

            // Personal Details
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:100',
            'marital_status' => 'nullable|string|max:50',
            'blood_type' => 'nullable|string|max:10',

            // Emergency Contact
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact_tel_no' => 'nullable|string|max:50',
            'emergency_contact_address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $employee = EmployeeRegistration::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Employee Registered Successfully',
            'data' => $employee
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = EmployeeRegistration::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee Not Found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => "Employee Found",
            'data' => $employee
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = EmployeeRegistration::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee Not Found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_no' => 'sometimes|required|string|unique:employee_registration,id_no,'.$id,
            'last_name' => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|required|string|max:255',

            // Other fields remain similar to store method, but with 'sometimes' or 'nullable'
            'middle_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:100',
            'marital_status' => 'nullable|string|max:50',
            'blood_type' => 'nullable|string|max:10',
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact_tel_no' => 'nullable|string|max:50',
            'emergency_contact_address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $employee->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => "Employee Updated Successfully",
            'data' => $employee
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = EmployeeRegistration::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee Not Found'
            ], 404);
        }

        $employee->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Employee Deleted Successfully",
            'data' => $employee
        ], 200);
    }

    /**
     * Search for employees
     */
    public function search(Request $request)
    {
        $query = $request->get('query');

        if (!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Search Query is Required'
            ], 400);
        }

        $employees = EmployeeRegistration::where('id_no', 'LIKE', "%{$query}%")
            ->orWhere('first_name', 'LIKE', "%{$query}%")
            ->orWhere('last_name', 'LIKE', "%{$query}%")
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $employees
        ], 200);
    }
}
