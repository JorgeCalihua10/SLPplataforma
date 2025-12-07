@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Editar Usuario') }}</div>

                <div class="card-body">
                    <form action="{{ url('/root/course/all/'.encrypt($all->id).'') }}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                       
                        <div class="form-group col-md-4">
                                <label for="clave">Clave</label>
                                <input type="text" class="form-control{{ $errors->has('clave') ? ' is-invalid' : '' }}" id="clave" name="clave" maxlength="60" value="{{ $all->key }}" placeholder="Ingrese una clave" required autofocus>
                                @if ($errors->has('clave'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('clave') }}</strong>
                                    </span>
                                @endif
                            </div>


                        <div class="row">
                            <div class="form-group col-md-4">
                            <label for="nombre">Nombre</label>
                                <input type="text" class="form-control{{ $errors->has('nombre') ? ' is-invalid' : '' }}" id="nombre" name="nombre" maxlength="60" value="{{ $all->name }}" placeholder="Ingrese un nombre" required autofocus>
                                @if ($errors->has('nombre'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('nombre') }}</strong>
                                    </span>
                                @endif
                              </div>


                              <div class="form-group col-md-4">
                                <label for="numero_de_semanas">Numero de Semanas</label>
                                <input type="text" class="form-control{{ $errors->has('numero_de_semanas') ? ' is-invalid' : '' }}" id="numero_de_semanas" name="numero_de_semanas" maxlength="60" value="{{ $all->number_of_weeks }}" placeholder="Ingrese numero_de_semanas" required autofocus>
                                @if ($errors->has('numero_de_semanas'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('numero_de_semanas') }}</strong>
                                    </span>
                                @endif
                            </div>


                            <div class="form-group col-md-4">
                                <label for="numero_de_horas">Numero de Horas</label>
                                <input type="text" class="form-control{{ $errors->has('numero_de_horas') ? ' is-invalid' : '' }}" id="numero_de_horas" name="numero_de_horas" maxlength="60" value="{{ $all->number_of_hours }}" placeholder="Ingrese numero_de_horas" required autofocus>
                                @if ($errors->has('numero_de_horas'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('numero_de_horas') }}</strong>
                                    </span>
                                @endif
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