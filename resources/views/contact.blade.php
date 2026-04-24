@extends('adminlte::page')

@section('title', 'Contacto')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0 text-dark">
                <i class="fas fa-address-book text-primary"></i> Contacto
            </h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                <li class="breadcrumb-item active">Contacto</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-body box-profile">
                    <div class="text-center mb-4 mt-2">
                        <div class="d-inline-block bg-light rounded-circle p-4 shadow-sm">
                            <i class="fas fa-building fa-3x text-primary"></i>
                        </div>
                    </div>

                    <h3 class="profile-username text-center">Nuestra Empresa</h3>
                    <p class="text-muted text-center">Soporte y Atención al Cliente</p>

                    <ul class="list-group list-group-unbordered mb-3 mt-4">
                        <li class="list-group-item">
                            <b><i class="fas fa-envelope text-info mr-1"></i> Email</b>
                            <a href="mailto:contacto@empresa.com" class="float-right text-decoration-none">contacto@empresa.com</a>
                        </li>
                        <li class="list-group-item">
                            <b><i class="fas fa-phone-alt text-success mr-1"></i> Teléfono</b>
                            <a href="tel:+528100000000" class="float-right text-decoration-none">81-0000-0000</a>
                        </li>
                        <li class="list-group-item">
                            <b><i class="fas fa-map-marker-alt text-danger mr-1"></i> Ubicación</b>
                            <span class="float-right text-muted">Ciudad, País</span>
                        </li>
                        <li class="list-group-item">
                            <b><i class="far fa-clock text-warning mr-1"></i> Horario</b>
                            <span class="float-right text-muted">9:00 AM - 6:00 PM</span>
                        </li>
                    </ul>

                    <a href="mailto:contacto@empresa.com" class="btn btn-primary btn-block shadow-sm">
                        <b><i class="fas fa-paper-plane mr-1"></i> Enviar Correo Rápido</b>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-info shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-headset mr-1"></i> Envíanos un Mensaje
                    </h3>
                </div>

                <form action="#" method="POST">
                    @csrf <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre Completo</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej. Juan Pérez">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="email">Correo Electrónico</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-at"></i></span>
                                        </div>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@correo.com">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="asunto">Asunto</label>
                            <input type="text" class="form-control" id="asunto" name="asunto" placeholder="¿En qué podemos ayudarte?">
                        </div>

                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea class="form-control" id="mensaje" name="mensaje" rows="4" placeholder="Escribe los detalles de tu consulta aquí..."></textarea>
                        </div>
                    </div>

                    <div class="card-footer bg-white text-right">
                        <button type="reset" class="btn btn-default mr-2">Limpiar</button>
                        <button type="submit" class="btn btn-info shadow-sm">
                            <i class="fas fa-paper-plane mr-1"></i> Enviar Mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
