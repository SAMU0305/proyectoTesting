<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Paciente</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
<section class="section">
    <div class="container">
        <h1 class="title has-text-centered">Registrar Paciente</h1>

        <!-- Mostrar mensaje de éxito -->
        @if(session('success'))
            <div class="notification is-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Mostrar errores de validación -->
        @if($errors->any())
            <div class="notification is-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formRegistrar" action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <!-- RUT -->
            <div class="field">
                <label class="label">RUT</label>
                <div class="control">
                    <input class="input" type="text" name="rut" placeholder="12345678-9" required>
                </div>
            </div>

            <!-- Nombres -->
            <div class="field">
                <label class="label">Nombres</label>
                <div class="control">
                    <input class="input" type="text" name="nombres" placeholder="Juan Carlos" required>
                </div>
            </div>

            <!-- Apellidos -->
            <div class="field">
                <label class="label">Apellidos</label>
                <div class="control">
                    <input class="input" type="text" name="apellidos" placeholder="Pérez González" required>
                </div>
            </div>

            <!-- Fecha de Nacimiento -->
            <div class="field">
                <label class="label">Fecha de Nacimiento</label>
                <div class="control">
                    <input class="input" type="date" name="fecha_nacimiento" required>
                </div>
            </div>

            <!-- Dirección -->
            <div class="field">
                <label class="label">Dirección</label>
                <div class="control">
                    <input class="input" type="text" name="direccion" placeholder="Calle Falsa 123" required>
                </div>
            </div>

            <!-- Ciudad -->
            <div class="field">
                <label class="label">Ciudad</label>
                <div class="control">
                    <input class="input" type="text" name="ciudad" placeholder="Santiago" required>
                </div>
            </div>

            <!-- Teléfono -->
            <div class="field">
                <label class="label">Teléfono</label>
                <div class="control">
                    <input class="input" type="text" name="telefono" placeholder="+56912345678">
                </div>
            </div>

            <!-- Email -->
            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" type="email" name="email" placeholder="correo@ejemplo.com" required>
                </div>
            </div>

            <!-- Estado Civil -->
            <div class="field">
                <label class="label">Estado Civil</label>
                <div class="control">
                    <div class="select">
                        <select name="estado_civil">
                            <option value="" selected>Seleccione</option>
                            <option value="Soltero/a">Soltero/a</option>
                            <option value="Casado/a">Casado/a</option>
                            <option value="Divorciado/a">Divorciado/a</option>
                            <option value="Viudo/a">Viudo/a</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Comentarios -->
            <div class="field">
                <label class="label">Comentarios</label>
                <div class="control">
                    <textarea class="textarea" name="comentarios" placeholder="Notas adicionales"></textarea>
                </div>
            </div>

            <!-- Botones -->
            <div class="field is-grouped is-grouped-centered mt-5">
                <div class="control">
                    <button type="button" class="button is-primary" onclick="confirmarRegistro()">Registrar Paciente</button>
                </div>
                <div class="control">
                    <button type="reset" class="button is-warning">Limpiar</button>
                </div>
                <div class="control">
                    <a class="button is-danger" href="{{ url('/') }}">Cerrar</a>
                </div>
            </div>

        </form>
    </div>
</section>

<script>
function confirmarRegistro() {
    const rut = document.querySelector('input[name="rut"]').value.trim();

    if (!rut) {
        alert('Debe ingresar un RUT');
        return;
    }

    // Usar la URL completa de Laravel
    fetch("{{ url('usuarios/check') }}/" + rut)
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                if (confirm('El RUT ya está registrado. ¿Desea sobreescribir al usuario?')) {
                    document.getElementById('formRegistrar').submit();
                }
            } else {
                document.getElementById('formRegistrar').submit();
            }
        });
}
</script>
</body>
</html>