<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Médico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
    <section class="section">
        <div class="container">
            <h1 class="title has-text-centered">Bienvenido al Registro Médico</h1>
            <p class="subtitle has-text-centered">Seleccione una opción para continuar</p>

            <div class="columns is-centered is-variable is-8">
                
                <!-- Sección Registrar -->
                <div class="column is-4">
                    <div class="card has-background-info-light">
                        <div class="card-content has-text-centered">
                            <h2 class="title is-4">Registrar Paciente</h2>
                            <p>Agregar un nuevo paciente al sistema con todos sus datos médicos.</p>
                            <!-- enlace para la otra pagina -->
                            <a class="button is-info mt-4" href="{{ route('registro') }}">Registrar</a>
                        </div>
                    </div>
                </div>

                <!-- Sección Buscar -->
                <div class="column is-4">
                    <div class="card has-background-success-light">
                        <div class="card-content has-text-centered">
                            <h2 class="title is-4">Buscar Paciente</h2>
                            <p>Buscar un paciente existente mediante sus APELLIDOS para ver información.</p>
                            <a class="button is-success mt-4" href="{{ route('busqueda') }}">Buscar</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</body>
</html>
