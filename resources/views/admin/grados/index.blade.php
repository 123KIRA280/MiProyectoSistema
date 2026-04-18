@extends('adminlte::page')

@section('content_header')
    <h1><b>Listado de grado</b></h1>
@stop

@section('content')
    
  <div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Registro de un nuevo grado</h3>

                <div class="card-tools">
                      <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalCreate">
                      Crear nuevo Grado
                    </button>

                 <!-- Modal -->
                <div class="modal fade" id="ModalCreate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                   <div class="modal-dialog">
                      <div class="modal-content">
                         <div class="modal-header" style="background-color: #007bff; color: white;">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Registro de un nuevo grado</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           <form action="{{ url('admin/grados/create') }}" method="POST">
                              @csrf
                              <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="nombre">Niveles</label><b>(*)</b>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                </div>
                                                <select  class="form-control" name="nivel_id_create" id="nivel_id_create" required>
                                                    <option value="">Seleccione una nivel</option>
                                                    @foreach ($niveles as $nivel)
                                                        <option value="{{ $nivel->id }}">
                                                            {{ $nivel->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('nivel_id-create')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="nombre">Nombre del grado</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-list-alt"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre_create"
                                                 value="{{ old('nombre_create') }}" 
                                                 placeholder="Escriba aqui..." required>
                                            </div>
                                            @error('nombre_create')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <button type="button" class="btn btn-secondary" 
                                    data-bs-dismiss="modal">Cancelar</button>
                           <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                           </form>
                        </div>
                     </div>
                   </div>
                </div>


                </div>

            </div>
            <div class="card-body">
                <table id="example" class="table table-bordered table-striped table-hover table-sm">
                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Niveles</th>
                            <th>Grados</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($niveles as $nivel)
                            <tr>
                                <td style="text-align: center">{{ $loop->iteration }}</td>
                                <td>{{ $nivel->nombre }}</td>
                                <td>
                                    @foreach ($nivel->grados as $grado)
                                        <button class="btn btn-info btn-sm btn-block">{{ $grado->nombre }}</button>
                                    @endforeach
                                </td>
                                <td>
                                  @foreach ($nivel->grados as $grado)
                                       <div class="row d-flex justify-content-center">
                                        <!-- Modal de edicion-->
                                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" 
                                    data-target="#ModalUpdate{{ $grado->id }}">
                                      <i class="fas fa-pencil-alt"></i>Editar
                                     </button>

                                     <form action="{{ url('/admin/grados/destroy', $grado->id) }}" method="post" 
                                     id="miformulario{{ $grado->id }}">
                                        @csrf
                                        @method('DELETE')
                                     <button type="submit" class="btn btn-danger btn-sm" onclick="preguntar(event)">
                                         <i class="fas fa-trash"></i>Eliminar
                                     </button>
                                     </form>
                                 </div>
                
                                <script>
                                 function preguntar(event) {
                                     event.preventDefault();

                                        Swal.fire({
                                            title: '¿Desea eliminar este registro?',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#d33',
                                            cancelButtonColor: '#3085d6',
                                            confirmButtonText: 'Eliminar',
                                            cancelButtonText: 'Cancelar',
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                document.getElementById('miFormulario{{$grado->id}}').submit();
                                            }
                                        });
                                    }
                                </script>
                 <!-- modal editar-->
                                <div class="modal fade" id="ModalUpdate{{ $grado->id }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Editar grado</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <form action="{{ url('/admin/grados/' .$grado->id)}}" method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="form-group">
                                                        <label>Niveles</label>
                                                        <select class="form-control" name="nivel_id" required>
                                                            @foreach ($niveles as $nivel)
                                                                <option value="{{ $nivel->id }}"
                                                                    {{$nivel->id == $grado->nivel_id ? 'selected' : '' }}>
                                                                    {{$nivel->nombre}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Nombre del grado</label>
                                                        <input type="text" class="form-control"
                                                            name="nombre" value="{{ $grado->nombre }}"
                                                            required>
                                                    </div>

                                                    <div class="d-flex justify-content-between">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                            Cancelar
                                                        </button>
                                                        <button type="submit" class="btn btn-success">
                                                            Actualizar
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                      
                    </tbody>
                </table>


            </div>

        </div>
    </div>
  </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    @if ($errors->any())
        @php
            $modalToShow = session('modal_id') ? 'ModalUpdate' . session('modal_id') : 'ModalCreate';
        @endphp
        <script>
            $(document).ready(function() {
                $('#{{ $modalToShow }}').modal('show');
            });
        </script>
        
    @endif
@stop