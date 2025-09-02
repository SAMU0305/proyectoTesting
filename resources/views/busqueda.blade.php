<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Paciente</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
    <section class="section">
        <div class="container">
            <h1 class="title has-text-centered">Buscar Paciente</h1>
            <p class="subtitle has-text-centered">Ingrese los APELLIDOS del paciente para buscar su información</p>

            <!-- Formulario de búsqueda -->
            <form id="formBuscar" action="{{ route('usuario.buscar') }}" method="GET">
                <div class="field has-addons is-justify-content-center">
                    <div class="control">
                        <input class="input" type="text" name="apellidos" placeholder="Ingrese Apellidos" value="{{ request('apellidos') }}" required>
                    </div>
                    <div class="control">
                        <button type="submit" class="button is-info">Buscar</button>
                    </div>
                </div>
            </form>

            
<!-- Mostrar mensaje de error desde sesión -->
@if(session('error'))
<div class="notification is-danger mt-4">
    {{ session('error') }}
</div>
@endif

<!-- Mostrar resultados si existe paciente -->
@if(isset($paciente))
<div id="resultados" class="box mt-5">
    <h2 class="title is-5">Resultados del Paciente</h2>
    <div class="content">
        <p><strong>RUT:</strong> {{ $paciente->rut }}</p>
        <p><strong>Nombres:</strong> {{ $paciente->nombres }}</p>
        <p><strong>Apellidos:</strong> {{ $paciente->apellidos }}</p>
        <p><strong>Fecha de Nacimiento:</strong> {{ $paciente->fecha_nacimiento }}</p>
        <p><strong>Dirección:</strong> {{ $paciente->direccion }}</p>
        <p><strong>Ciudad:</strong> {{ $paciente->ciudad }}</p>
        <p><strong>Teléfono:</strong> {{ $paciente->telefono }}</p>
        <p><strong>Email:</strong> {{ $paciente->email }}</p>
        <p><strong>Estado Civil:</strong> {{ $paciente->estado_civil }}</p>
        <p><strong>Comentarios:</strong> {{ $paciente->comentarios }}</p>
    </div>
</div>
@endif

        </div>
    </section>

    <!-- Botones disponibles siempre -->
<div class="field is-grouped is-justify-content-center mt-4">

<div class="control">
    <button type="button" class="button is-warning"
        onclick="document.getElementById('formBuscar').reset(); 
                 document.getElementById('resultados').innerHTML = '';
                 document.querySelector('input[name=apellidos]').value = '';">
        Limpiar
    </button>
</div>
    
    <div class="control">
        <button type="button" class="button is-danger" onclick="window.location.href='{{ url('/') }}'">Cerrar</button>
    </div>
</div>


</body>
</html>