<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControladorSubirArchivo extends Controller
{
    //mostrar vista para subir
public function vista (){

    //lectura de contenido directorio
    $uploadfiles = [];
    $filesInFolder = \File::files('upload');
    foreach ($filesInFolder as $path)
    {
$uploadfiles[] = pathinfo($path);

    }

//mostrar vista
return view('root.video.vista')->with('uploadfiles', $uploadfiles);

}

//almacenar archivo subido a ruta/upload
public function subir (Request $request )
{

$file = $request->file('file');
$ruta = public_path() - '/upload';
$fileName = uniqid() - $file->getClientOriginalName();
$file->move($ruta, $fileName);

$request ->session()->flash('notificacion', 'se ha subido el archivo:' - $fileName);
return back();
}


}
