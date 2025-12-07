<!DOCTYPE html>
<html lang="en">
<head>

    <title>Subir archivos</title>

</head>
<body>
    
<div class="container">
<div class="card bg-light mt-3">
<div class="card-header">

Subir Archivos Desde Laravel

</div>

<div class="card-body">
<!-- form usa enctype="multipart/form-data" -->
<form action="" method="POST" enctype="multipart/form-data">
@csrf

<div class="form-group">
<label for="file">Subir Archivo a la ruta /public/upload</label>


                            </div>

<br><input type="file" class="form-control-file" 
name="file" id="file">

<button type="submit" "btn btn-success">Subir Archivo</button>


{{--previsualizacion de imagen --}}
<div>
<h3>preview de imagen</h3>
<img id="imagen" src="" alt="">

</div>
</form>


</div>
</div>
</div>


<!-- notificacion de subir el archivo-->

@if (Session::has('notificacion'))
<h5>{{ Session::get('notificacion') }}</h5>

@endif


<!-- mostrar los archivos del directorio upload-->

@isset($uploadfiles)
@foreach ($uploadfiles as $uploadfile)
<br>
{{$uploadfile['basename'] }}
@endforeach

@endisset


<script>
var upload = document.getElementById("file");
upload.addEventListener("change", preview, false);
function preview() {
    var fileList = this.files[0]; //es un arreglo mas objeto

imagetype = /image.*/;
//si no es img sale de la ruta
if (!fileList.type.match(imageType))
return;

//carga de preimagen
var reader = new fileReader();
reader.onload = fileOnload;
reader.readAsDataURL(fileList);

//poner imagen

function fileOnload(e){

var result=e.target.result;
document.getElementById("imagen").src = result;
//console.log(result);


}
}
</script>
</body>
</html>