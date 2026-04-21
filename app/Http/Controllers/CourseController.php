<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Instructor;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $courses = Course::all();
        $instructors = Instructor::all();
        return view("courses", compact("courses", "instructors"));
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
    public function store(Request $request){
        $course = new Course;
        $course->title = $request->titulo;
        $course->description = $request->descripcion;
        $course->duration_hours = $request->duracion;
        $course->capacity = $request->capacidad;
        $course->instructor_id = $request->instructores;
        $course->save();
        return redirect()->route("courses.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id){
        $course = Course::find($id);
        $instructors = Instructor::all();
        return view("courses_edit", compact("course", "instructors"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        $course = Course::find($id);
        $course->title = $request->titulo;
        $course->description = $request->descripcion;
        $course->duration_hours = $request->duracion;
        $course->capacity = $request->capacidad;
        $course->save();
        return redirect()->route("courses.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        $course = Course::find($id);
        $course->delete();
        return redirect()->route("courses.index");
    }
}
