<?php

namespace App\Http\Controllers\root;
use App\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index(){
        $all = Role::all();
        return view('root.rol.index', ['all'=>$all]);
    }

    public function create()
    {
        $all = Role::all();
        return view('root.rol.create', ['all'=>$all]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:60|string',
           
        ]);

       
        $usernew = new Role;
        $usernew->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
      
        $usernew->save();

        return redirect()->action('Root\RolController@index')->with('status','Rol creado exitosamente');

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
        $rol = decrypt($id);
        $all = Role::find($rol);
      
        return view('root.rol.edit', ['all'=>$all]);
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
        $rol = decrypt($id);
        $request->validate([
            'nombre' => 'required|max:60|string',
        ]);
        
        $userupdate = Role::find($rol);
        $userupdate->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
      
        $userupdate->save();

        return redirect()->action('Root\RolController@index')->with('status','Rol editado exitosamente');

    }

    /*
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $rol = decrypt($id);

        $userdelete = Role::find($rol);
        $userdelete->delete();
        
        return redirect()->action('Root\RolController@index')->with('status','Rol eliminado exitosamente');
    }
}
