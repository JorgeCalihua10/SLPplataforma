<?php

namespace App\Http\Controllers\Root;
use App\User;
use App\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $all = User::all();
        return view('root.user.index', ['all'=>$all]);
    }


    public function create()
    {
        $all = Role::all();
        return view('root.user.create', ['all'=>$all]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

       if($request->hasFile('image')){

        $file = $request->file('image');
        $name = time().$file->getClientOriginalName();
        $file->move(public_path().'/img/user', $name);
      //  return $name;

       }

        $request->validate([
            'nombre' => 'required|max:60|string',
            'telefono' => 'required|max:20',
            'email' => 'required|string|email|max:100|unique:users,email',
            'password' => 'required|string|min:8|max:255|confirmed',
            'rol' => 'required|numeric|digits_between:1,20',
        ]);

       
        $usernew = new User;
        $usernew->full_name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
        $usernew->phone = $request->telefono;
        $usernew->email = $request->email;
        $usernew->password = Hash::make($request->password);
        $usernew->image = $name;
        $usernew->role_id = $request->rol;
        $usernew->save();

        return redirect()->action('Root\UserController@index')->with('status','Usuario creado exitosamente');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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


        $user = decrypt($id);
        $all = User::find($user);
        $all2 = Role::all();
        return view('root.user.edit', ['all'=>$all, 'all2'=>$all2]);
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
       

        $user = decrypt($id);
        $request->validate([
            'nombre' => 'required|max:60|string',
            
            'telefono' => 'required|max:20',
            'email' => 'required|string|email|max:100|unique:users,email,'.$user,
            
            'rol' => 'required|numeric|digits_between:1,20',
        ]);
        
        $userupdate = User::find($user);
        $userupdate->full_name = mb_convert_case($request->nombre, MB_CASE_TITLE,"UTF-8");
       
        $userupdate->phone = $request->telefono;
        $userupdate->email = $request->email;
        
        $userupdate->role_id = $request->rol;
        $userupdate->save();

        return redirect()->action('Root\UserController@index')->with('status','Usuario editado exitosamente');

    }

    /*
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = decrypt($id);

        $userdelete = User::find($user);
        $userdelete->delete();
        
        return redirect()->action('Root\UserController@index')->with('status','Usuario eliminado exitosamente');
    }

    
}
