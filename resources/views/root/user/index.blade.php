@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('USUARIOS') }}</div>
                <a href="{{ url('/root/user/all/create') }}" class="btn btn-success">Añadir</a>
                <div class="card-body">
                    
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('status') }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nombre Completo</th>
                                <th scope="col">Perfil Academico</th>
                                <th scope="col">RFC</th>
                                <th scope="col">Direccion</th>
                                <th scope="col">Telefono</th>
                                <th scope="col">Fecha de Nacimiento</th>
                                <th scope="col">Matricula</th>
                                <th scope="col">Modalidad</th>
                                <th scope="col"></th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- {{$i = 1}} -->
                            @foreach($all as $info)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>{{ $info->full_name }}  </td>
                                <td>{{ $info->academic_profile}}</td>
                                <td>{{ $info->rfc }}</td>
                                <td>{{ $info->address }}</td>
                                <td>{{ $info->phone }}</td>
                                <td>{{ $info->date_of_birth }}</td>
                                <td>{{ $info->key }}</td>
                                <td>{{ $info->mode }}</td>
                          


                            
                                <td> 
                                    <a href="{{ url('/root/user/all/'.encrypt($info->id).'/edit') }}" class="btn btn-warning" role="button">Editar</a> 
                                </td>
                                <td>
                                    <form action="{{ url('/root/user/all/'.encrypt($info->id)) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection