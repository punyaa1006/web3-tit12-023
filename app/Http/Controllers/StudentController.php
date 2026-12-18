<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
    public function index(){
        $students = Student::all();

        return response()->json([
            "success" =>true,
            "message" =>"ดึงข้อมูลสำเร็จ",
            "data" => $students
        ]);
    }

    public function show($id){

      $students = Student::find($id);

        if(!$students){
           return response()->json([
               "success" =>false,
               "message" =>"ไม่พบข้อมูล",
                ], 404);
    }

        return response()->json([
            "success" =>true,
            "message" =>"ดึงข้อมูลสำเร็จ",
            "data" => $students
        ]);
    }

    public function store(Request $request){

        $students = Student::create([
            "name" => $request->name,
            "email" => $request->email,
            "gender" => $request->gender,
        ]);

        return response()->json([
            "success" =>true,
            "message" =>"เพิ่มข้อมูลสำเร็จ",
            "data" => $students
        ], 201);
    }

    public function update(Request $request, Student $student){

        $student->update($request->all());

         return response()->json([
            "success" =>true,
            "message" =>"แก้ไขข้อมูลสำเร็จ",
            "data" => $student
        ], 200);
    }

    public function delete(Student $student){
        $student->delete();

        return response()->json([
            "success" =>true,
            "message" =>"ลบข้อมูลสำเร็จ",
            "data" => $student
        ], 200);
    }
}
