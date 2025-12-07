<?php

namespace App\Http\Controllers\root;
use App\Engineering;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EngineeringController extends Controller
{
    public function index(){
        $all = Engineering::all();
        return view('root.engineering.index', ['all'=>$all]);
    }

    public function create()
    {
        $all = Engineering::all();
        return view('root.engineering.create', ['all'=>$all]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:60|string',
           
        ]);

       
        $usernew = new Engineering;
        $usernew->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
      
        $usernew->save();

        return redirect()->action('Root\EngineeringController@index')->with('status','Ingeniería creado exitosamente');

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
        $engineering = decrypt($id);
        $all = Engineering::find($engineering);
      
        return view('root.engineering.edit', ['all'=>$all]);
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
        $engineering = decrypt($id);
        $request->validate([
            'nombre' => 'required|max:60|string',
        ]);
        
        $userupdate = Engineering::find($engineering);
        $userupdate->name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
      
        $userupdate->save();

        return redirect()->action('Root\EngineeringController@index')->with('status','Ingeniería editado exitosamente');

    }

    /*
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $engineering = decrypt($id);

        $userdelete = Engineering::find($engineering);
        $userdelete->delete();
        
        return redirect()->action('Root\EngineeringController@index')->with('status','Rol eliminado exitosamente');
    }
}
