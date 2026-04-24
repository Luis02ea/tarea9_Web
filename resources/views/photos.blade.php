@extends('adminlte::page')

@section('title', 'Fotografías')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0 text-dark">
                <i class="fas fa-images text-info"></i> Galería de Fotos
            </h1>
        </div>
        <div class="col-sm-6 text-right">
            <button class="btn btn-primary shadow-sm">
                <i class="fas fa-upload mr-1"></i> Subir Nueva Foto
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-info shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="#" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Buscar por nombre o álbum...">
                    <div class="input-group-append">
                        <button class="btn btn-info" type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x300/e9ecef/495057?text=Foto+1" class="card-img-top" alt="Foto 1" style="object-fit: cover; height: 200px;">

                <div class="card-body p-3">
                    <h5 class="card-title text-truncate d-block mb-1" title="Evento Corporativo 2023">Evento Corporativo 2023</h5>
                    <p class="card-text text-muted small mb-0">
                        <i class="far fa-calendar-alt mr-1"></i> 15 Oct 2023
                    </p>
                    <p class="card-text text-muted small">
                        <i class="fas fa-folder mr-1"></i> Álbum: Eventos
                    </p>
                </div>

                <div class="card-footer bg-white p-2 d-flex justify-content-between">
                    <button class="btn btn-sm btn-outline-secondary" title="Ver tamaño completo">
                        <i class="fas fa-eye"></i>
                    </button>
                    <div>
                        <button class="btn btn-sm btn-outline-primary" title="Editar detalles">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar foto">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x300/e9ecef/495057?text=Foto+2" class="card-img-top" alt="Foto 2" style="object-fit: cover; height: 200px;">
                <div class="card-body p-3">
                    <h5 class="card-title text-truncate d-block mb-1" title="Lanzamiento de Producto">Lanzamiento de Producto</h5>
                    <p class="card-text text-muted small mb-0">
                        <i class="far fa-calendar-alt mr-1"></i> 02 Nov 2023
                    </p>
                    <p class="card-text text-muted small">
                        <i class="fas fa-folder mr-1"></i> Álbum: Marketing
                    </p>
                </div>
                <div class="card-footer bg-white p-2 d-flex justify-content-between">
                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></button>
                    <div>
                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="https://via.placeholder.com/400x300/e9ecef/495057?text=Foto+3" class="card-img-top" alt="Foto 3" style="object-fit: cover; height: 200px;">
                <div class="card-body p-3">
                    <h5 class="card-title text-truncate d-block mb-1" title="Oficinas Principales">Oficinas Principales</h5>
                    <p class="card-text text-muted small mb-0">
                        <i class="far fa-calendar-alt mr-1"></i> 20 Dic 2023
                    </p>
                    <p class="card-text text-muted small">
                        <i class="fas fa-folder mr-1"></i> Álbum: Instalaciones
                    </p>
                </div>
                <div class="card-footer bg-white p-2 d-flex justify-content-between">
                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></button>
                    <div>
                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm border-dashed text-center d-flex align-items-center justify-content-center" style="border: 2px dashed #ced4da; min-height: 250px; cursor: pointer;">
                <div class="text-muted">
                    <i class="fas fa-plus-circle fa-3x mb-2 text-primary"></i>
                    <h5>Agregar Foto</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-center mt-3">
        <ul class="pagination pagination-sm">
            <li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
        </ul>
    </div>
@stop

@section('css')
    <style>
        /* Efecto hover suave para las tarjetas de imagen */
        .card:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease-in-out;
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .border-dashed:hover {
            background-color: #f8f9fa;
        }
    </style>
@stop
