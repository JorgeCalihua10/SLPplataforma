<?php

namespace App\Http\Controllers\Root;
use App\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
        public function index(){
            $all = Student::all();
            return view('root.student.index', ['all'=>$all]);
        }
        

        public function create()
        {
            $all = Student::all();
            return view('root.student.create', ['all'=>$all]);
        }


        public function store(Request $request)
        {
            $request->validate([
                'nombre' => 'required|max:60|string',
                'perfil' => 'required|max:60|string',
                'rfc' => 'required|max:60|string',
                'direccion' => 'required|max:60|string',
                'telefono' => 'required|max:60|string',
                'nacimiento' => 'required|max:20',
                'matricula' => 'required|max:20',
                'modalidad' => 'required|max:20',
              
            ]);
    
           
            $studentnew = new Student;
            $studentnew->full_name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
            $studentnew->academic_profile = $request->perfil;
            $studentnew->rfc = $request->rfc;
            $studentnew->address = $request->direccion;
            $studentnew->phone = $request->telefono;
            $studentnew->date_of_birth = $request->nacimiento;
            $studentnew->key = $request->matricula;
            $studentnew->mode = $request->modalidad;
           
           $studentnew->save();
    
            return redirect()->action('Root\StudentController@index')->with('status','Alumno creado exitosamente');
    
        }

        public function show($id)
        {  
           // $students = \SLPplataforma\Student::find($id);
           // $view = view ('students.show', compact ('students'));
           // $pdf = \app::make('dompdf.wrapper');
           // $pdf->loadHTML($view);
          //  return $pdf->stream('students');

       }


        public function edit($id)
        {
            $student = decrypt($id);
            $all = Student::find($student);
          
            return view('root.student.edit', ['all'=>$all]);
        }



        public function update(Request $request, $id)
        {
            $student = decrypt($id);
            $request->validate([
                'nombre' => 'required|max:60|string',
                'perfil' => 'required|max:60|string',
                'rfc' => 'required|max:60|string',
                'direccion' => 'required|max:60|string',
                'telefono' => 'required|max:60|string',
                'nacimiento' => 'required|max:20',
                'matricula' => 'required|max:20',
                'modalidad' => 'required|max:20',
                
            ]);
            
            $studentupdate= Student::find($student);

            $studentupdate->full_name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
            $studentupdate->academic_profile = $request->perfil;
            $studentupdate->rfc = $request->rfc;
            $studentupdate->address = $request->direccion;
            $studentupdate->phone = $request->telefono;
            $studentupdate->date_of_birth = $request->nacimiento;
            $studentupdate->key = $request->matricula;
            $studentupdate->mode = $request->modalidad;

            $studentupdate->save();
    
            return redirect()->action('Root\StudentController@index')->with('status','Alumno editado exitosamente');
    
        }
    


        public function destroy($id)
        {
            $student = decrypt($id);
    
            $userdelete = Student::find($student);
            $userdelete->delete();
            
            return redirect()->action('Root\StudentController@index')->with('status','Alumno eliminado exitosamente');
        }
    }
    










    