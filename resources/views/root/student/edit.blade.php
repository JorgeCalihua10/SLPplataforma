@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Editar Alumno') }}</div>

                <div class="card-body">
                    <form action="{{ url('/root/student/all/'.encrypt($all->id).'') }}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf

                        <div class="row">
                          
                        <div class="form-group col-md-4">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control{{ $errors->has('nombre') ? ' is-invalid' : '' }}" id="nombre" name="nombre" maxlength="60" value="{{ $all->full_name }}" placeholder="Ingrese un nombre" required autofocus>
                                @if ($errors->has('nombre'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('nombre') }}</strong>
                                    </span>
                                @endif
                            </div>


                            <div class="form-group col-md-4">
                                <label for="perfil">Perfil Academico</label>
                                <input type="text" class="form-control{{ $errors->has('perfil') ? ' is-invalid' : '' }}" id="perfil" name="perfil" maxlength="60" value="{{ $all->academic_profile }}" placeholder="Ingrese un perfil" required autofocus>
                                @if ($errors->has('perfil'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('perfil') }}</strong>
                                    </span>
                                @endif
                            </div>



                         
                            <div class="form-group col-md-4">
                                <label for="rfc">Rfc</label>
                                <input type="text" class="form-control{{ $errors->has('rfc') ? ' is-invalid' : '' }}" id="rfc" name="rfc" maxlength="60" value="{{ $all->rfc}}" placeholder="Ingrese un rfc" required autofocus>
                                @if ($errors->has('rfc'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('rfc') }}</strong>
                                    </span>
                                @endif
                            </div>
							
						 </div>	
                            

                          <div class="row">
                            <div class="form-group col-md-4">
                            <label for="direccion">Direccion</label>
                                <input type="text" class="form-control{{ $errors->has('direccion') ? ' is-invalid' : '' }}" id="direccion" name="direccion" maxlength="60" value="{{ $all->address}}" placeholder="Ingrese una direccion" required autofocus>
                                @if ($errors->has('direccion'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('direccion') }}</strong>
                                    </span>
                                @endif
                            </div>

                        

                    
                            <div class="form-group col-md-4">
                                <label for="telefono">Teléfono</label>
                                <input type="text" class="form-control{{ $errors->has('telefono') ? ' is-invalid' : '' }}" id="telefono" name="telefono" maxlength="20" value="{{ $all->phone}}" placeholder="Ingrese un teléfono" required autofocus>
                                @if ($errors->has('telefono'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('telefono') }}</strong>
                                    </span>
                                @endif
                            </div>


                      
                            <div class="form-group col-md-4">
                                <label for="nacimiento">Fecha De Nacimiento</label>
                                <input type="text" class="form-control{{ $errors->has('nacimiento') ? ' is-invalid' : '' }}" id="nacimiento" name="nacimiento" maxlength="60" value="{{ $all->date_of_birth}}" placeholder="Ingrese una fecha de nacimiento" required autofocus>
                                @if ($errors->has('nacimiento'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('nacimiento') }}</strong>
                                    </span>
                                @endif
                            </div>
       </div>
                            
                         <div class="row">
                            <div class="form-group col-md-6">
                                <label for="matricula">Matricula</label>
                                <input type="text" class="form-control{{ $errors->has('matricula') ? ' is-invalid' : '' }}" id="matricula" name="matricula" maxlength="60" value="{{ $all->key}}" placeholder="Ingrese una matricula" required autofocus>
                                @if ($errors->has('matricula'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('matricula') }}</strong>
                                    </span>
                                @endif
                            </div>


                            
                          
                            <div class="form-group col-md-6">
                                <label for="modalidad">Modalidad</label>
                                <input type="text" class="form-control{{ $errors->has('modalidad') ? ' is-invalid' : '' }}" id="modalidad" name="modalidad" maxlength="60" value="{{ $all->mode}}" placeholder="Ingrese una modalidad" required autofocus>
                                @if ($errors->has('modalidad'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('modalidad') }}</strong>
                                    </span>
                                @endif
                            </div>
						  </div>	





























                      
                        <div class="row">
                            <div class="form-group col-md-12" align="right">
                                <button class="btn btn-success">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$( document ).ready(function() {
    $("#telefono").inputmask({"mask": "(+52) 999-999-99-99"});
});
</script>

@endsection