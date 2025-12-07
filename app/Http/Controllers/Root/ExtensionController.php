<?php

namespace App\Http\Controllers\root;
use App\Extension;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    public function index(){
        $all = Extension::all();
        return view('root.extension.index', ['all'=>$all]);
    }

    public function create()
    {
        $all = Extension::all();
        return view('root.extension.create', ['all'=>$all]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:60|string',
            'direccion' => 'required|max:60|string',
            'telefono' => 'required|max:20',
          
        ]);

       
        $usernew = new Extension;
        $usernew->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
        $usernew->address = $request->direccion;
        $usernew->phone = $request->telefono;
        $usernew->save();

        return redirect()->action('Root\ExtensionController@index')->with('status','Extensión creada exitosamente');

    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $extension = decrypt($id);
        $all = Extension::find($extension);
      
        return view('root.extension.edit', ['all'=>$all]);
    }


    public function update(Request $request, $id)
    {
        $extension = decrypt($id);
        $request->validate([
            'nombre' => 'required|max:60|string',
            'direccion' => 'required|max:60|string',
            'telefono' => 'required|max:20',
        ]);
        
        $userupdate = Extension::find($extension);
        $userupdate->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
        $userupdate->address = $request->direccion;
        $userupdate->phone = $request->telefono;
        $userupdate->save();

        return redirect()->action('Root\ExtensionController@index')->with('status','Extensión editado exitosamente');

    }

    public function destroy($id)
    {
        $extension = decrypt($id);

        $extensiondelete = Extension::find($extension);
        $extensiondelete->delete();
        
        return redirect()->action('Root\ExtensionController@index')->with('status','Extensión eliminado exitosamente');
    }
    
}
