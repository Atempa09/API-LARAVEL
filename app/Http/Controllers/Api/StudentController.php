<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            return response()->json([
                "status"=> "error",
                "message"=> "No se encontraron estudiantes"
            ], 200);
        }

        return response()->json($students, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'required|email|unique:students,email',
            'phone'=> 'required',
            'language'=> 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message'=> 'Datos incorrectos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $student = Student::create($request->all());

        return response()->json($student, 201);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Estudiante no encontrado'
            ], 404);
        }

        return response()->json($student, 200);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Estudiante no encontrado'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status'=> 'success',
            'message'=> 'Estudiante eliminado'
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Estudiante no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'email'=> 'required|email',
            'phone'=> 'required',
            'language'=> 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $student->update($request->all());

        return response()->json([
            'status'=> 'success',
            'message'=> 'Estudiante actualizado con éxito',
            'data'=> $student
        ], 200);
    }

    public function updatePart(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Estudiante no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'email'=> 'email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Error al validar los datos',
                'errors'=> $validator->errors()
            ], 400);
        }

        $student->update($request->all());

        return response()->json([
            'status'=> 'success',
            'message'=> 'Estudiante actualizado parcialmente',
            'data'=> $student
        ], 200);
    }
}