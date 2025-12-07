<?php

namespace App\Http\Controllers\root;
use App\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){
        $all = Course::all();
        return view('root.course.index', ['all'=>$all]);
    }

    public function create()
    {
        $all = Course::all();
        return view('root.course.create', ['all'=>$all]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'clave' => 'required|max:60|string',
            'nombre' => 'required|max:60|string',
            'numero_de_semanas' => 'required|max:60|string',
            'numero_de_horas' => 'required|max:60|string',
           
        ]);






       
            $coursenew = new Course;
            $coursenew->key = $request->clave;
            $coursenew->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
            $coursenew->number_of_weeks = $request->numero_de_semanas;
            $coursenew->number_of_hours = $request->numero_de_horas;
            
           $coursenew->save();
      







        return redirect()->action('Root\CourseController@index')->with('status','Curso creado exitosamente');

    }

    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function edit($id)
    {
        $course = decrypt($id);
        $all = Course::find($course);
      
        return view('root.course.edit', ['all'=>$all]);
    }

    /*
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $course = decrypt($id);
        $request->validate([
            'clave' => 'required|max:60|string',
            'nombre' => 'required|max:60|string',
            'numero_de_semanas' => 'required|max:60|string',
            'numero_de_horas' => 'required|max:60|string',


        ]);
        
        $courseupdate = Course::find($course);

        $courseupdate->key = $request->clave;
        $courseupdate->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
        $courseupdate->number_of_weeks = $request->numero_de_semanas;
        $courseupdate->number_of_hours = $request->numero_de_horas;
      
        $courseupdate->save();

        return redirect()->action('Root\CourseController@index')->with('status','Curso editado exitosamente');

    }

    /*
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course = decrypt($id);

        $coursedelete = Course::find($course);
        $coursedelete->delete();
        
        return redirect()->action('Root\CourseController@index')->with('status','Curso eliminado exitosamente');
    }
}


















