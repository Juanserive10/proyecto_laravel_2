<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instructor;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $instructors = Instructor::all();
        return view("instructors", compact("instructors"));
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
        $instructor = new Instructor;
        $instructor->name = $request->nombre;
        $instructor->specialty = $request->especialidad;
        $instructor->email = $request->email;
        $instructor->phone = $request->telefono;
        $instructor->save();
        return redirect()->route("instructors.index");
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
        $instructor = Instructor::find($id);
        return view("instructors_edit", compact("instructor"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        $instructor = Instructor::find($id);
        $instructor->name = $request->nombre;
        $instructor->specialty = $request->especialidad;
        $instructor->email = $request->email;
        $instructor->phone = $request->telefono;
        $instructor->save();
        return redirect()->route("instructors.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        $instructor = Instructor::find($id);
        $instructor->delete();
        return redirect()->route("instructors.index");
    }
}
