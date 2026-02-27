<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vehículo</title>

 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0"> Editar Vehículo</h4>
                </div>

                <div class="card-body">

                    @if ($errors->any())
    <div class="alert alert-danger">
         Error: faltan campos por completar
    </div>
@endif

                    <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" name="marca"
                                   class="form-control"
                                   value="{{ old('marca', $vehiculo->marca) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo"
                                   class="form-control"
                                   value="{{ old('modelo', $vehiculo->modelo) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Año</label>
                            <input type="number" name="anio"
                                   class="form-control"
                                   value="{{ old('anio', $vehiculo->anio) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Color</label>
                            <input type="text" name="color"
                                   class="form-control"
                                   value="{{ old('color', $vehiculo->color) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" name="precio"
                                   class="form-control"
                                   value="{{ old('precio', $vehiculo->precio) }}">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
                                Volver
                            </a>

                            <button type="submit" class="btn btn-warning">
                                Actualizar Vehículo
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>