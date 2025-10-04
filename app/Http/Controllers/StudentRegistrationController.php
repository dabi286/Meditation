<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\StudentRegistration;



class StudentRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = StudentRegistration::all();
        return response()->json(['data' => $students], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_number' => 'required|string|unique:student_registration,id_number',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'age' => 'required|integer',
            'status' => 'required|string|max:255',

            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'parents_address' => 'required|string',
            'parents_tel_no' => 'required|string|max:255',

            'birth_place' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'citizenship' => 'required|string|max:100',
            'religion' => 'required|string|max:100',

            'emergency_contact_person' => 'required|string|max:255',
            'emergency_contact_number' => 'required|string|max:255',
            'address' => 'required|string',

            // New fields (optional)
            'medical_history' => 'nullable|string',
            'food_or_medicine_allergy' => 'nullable|string',
            'maintenance_medicine' => 'nullable|string',
            'covid_vaccine_status' => 'nullable|in:unvaccinated,fully_vaccinated,fully_vaccinated_with_booster',
            'covid_vaccine_name' => 'nullable|string|max:255',
            'covid_vaccine_date' => 'nullable|date',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = StudentRegistration::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Student Registered Successfully',
            'data' => $student
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = StudentRegistration::find($id);

        if(!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Student Not Found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => "Student Found",
            'data' => $student
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = StudentRegistration::find($id);

        if(!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Student Not Found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_number' => 'sometimes|required|string|unique:student_registration,id_number,'.$id,
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'birth_date' => 'sometimes|required|date',
            'age' => 'sometimes|required|integer|min:0',
            'gender' => 'sometimes|required|string|max:50',
            // Optional fields
            'middle_name' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'year_level' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'parents_address' => 'nullable|string',
            'parents_tel_no' => 'nullable|string|max:50',
            'birth_place' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',

            // New fields
            'medical_history' => 'nullable|string',
            'food_or_medicine_allergy' => 'nullable|string',
            'maintenance_medicine' => 'nullable|string',
            'covid_vaccine_status' => 'nullable|in:unvaccinated,fully_vaccinated,fully_vaccinated_with_booster',
            'covid_vaccine_name' => 'nullable|string|max:255',
            'covid_vaccine_date' => 'nullable|date',
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => "Student Updated Successfully",
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = StudentRegistration::find($id);

        if(!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Student Not Found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Student Deleted Successfully",
            'data' => $student
        ], 200);
    }

    public function search(Request $request) {
        $query = $request->get('query');

        if(!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Search Query is Required'
            ], 400);
        }

        $students = StudentRegistration::where('id_number', 'LIKE', "%{$query}%")
            ->orWhere('first_name', 'LIKE', "%{$query}%")
            ->orWhere('last_name', 'LIKE', "%{$query}%")
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $students
        ], 200);
    }
}
