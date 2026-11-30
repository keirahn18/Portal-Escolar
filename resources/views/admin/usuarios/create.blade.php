<!DOCTYPE html>
<html lang="es" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Personal - E.P.E.P. N° 436</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-full flex flex-col justify-between font-sans text-slate-800 antialiased overflow-y-auto">

    <!-- Navbar -->
   @include('layouts.nav')

    <!-- Formulario Principal -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 md:p-8">
        <div class="max-w-xl w-full bg-white rounded-2xl shadow-xl border border-slate-200/80 p-6 sm:p-8 space-y-6 my-auto">

            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Alta de Docentes y Directivos</h2>
                <p class="text-sm text-slate-500 mt-1">Ingresá los datos asignados por la dirección para crear la cuenta</p>
            </div>

            <!-- Mostrar Errores de Validación (como usuario repetido o correo no válido) -->
            @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded-r-xl text-sm text-red-700 shadow-sm">
                <p class="font-semibold mb-1">Por favor corregí los siguientes problemas:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.usuarios.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Nombre y Apellido -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-slate-700 mb-1">Nombre</label>
                        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required autofocus
                            placeholder="Ej: María"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition text-slate-800 bg-slate-50/50 focus:bg-white">
                    </div>

                    <div>
                        <label for="apellido" class="block text-sm font-semibold text-slate-700 mb-1">Apellido</label>
                        <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" required
                            placeholder="Ej: González"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition text-slate-800 bg-slate-50/50 focus:bg-white">
                    </div>
                </div>

                <!-- Correo Institucional Asignado -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                        Correo Institucional (esc-DNI@gmail.com)
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        placeholder="esc-40123456@gmail.com"
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition text-slate-800 bg-slate-50/50 focus:bg-white">
                    <p class="text-xs text-slate-400 mt-1">Formato obligatorio otorgado por dirección: <code>esc-[Número de DNI]@gmail.com</code></p>
                </div>

                <!-- Turno y Grado/Sección -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="turno" class="block text-sm font-semibold text-slate-700 mb-1">Turno</label>
                        <select
                            name="turno"
                            id="turno"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                            <option value="">-- Seleccionar Turno --</option>
                            <option value="M" {{ old('turno') === 'M' ? 'selected' : '' }}>M (Mañana)</option>
                            <option value="T" {{ old('turno') === 'T' ? 'selected' : '' }}>T (Tarde)</option>
                        </select>
                    </div>

                    <div>
                        <label for="grado_seccion" class="block text-sm font-semibold text-slate-700 mb-1">Grado / Sección</label>
                        <input
                            type="text"
                            name="grado_seccion"
                            id="grado_seccion"
                            value="{{ old('grado_seccion') }}"
                            placeholder="Ej: 5°A"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                    </div>
                </div>

                <!-- Área Especial -->
                <div>
                    <label for="area_especial" class="block text-sm font-semibold text-slate-700 mb-1">Área Especial</label>
                    <select
                        name="area_especial"
                        id="area_especial"
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition text-slate-800 bg-slate-50/50 focus:bg-white cursor-pointer"
                    >
                        <option value="">-- Sin área especial --</option>
                        <option value="Música" {{ old('area_especial') === 'Música' ? 'selected' : '' }}>Música</option>
                        <option value="Plástica" {{ old('area_especial') === 'Plástica' ? 'selected' : '' }}>Plástica</option>
                        <option value="Folklore" {{ old('area_especial') === 'Folklore' ? 'selected' : '' }}>Folklore</option>
                        <option value="Educación física" {{ old('area_especial') === 'Educación física' ? 'selected' : '' }}>Educación física</option>
                    </select>
                </div>

                <!-- Contraseña Inicial -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Contraseña Inicial</label>
                    <div class="relative flex items-center">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Mínimo 8 caracteres"
                            class="w-full pr-11 px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Mostrar u ocultar contraseña"
                            class="absolute right-3 text-slate-400 hover:text-slate-600 focus:outline-none"
                        >
                            <!-- Ojito abierto -->
                            <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Ojito tachado -->
                            <svg id="iconEyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Selección de Rol -->
                <div>
                    <label for="fk_id_rol" class="block text-sm font-semibold text-slate-700 mb-1">Rol a Asignar</label>
                    <select name="fk_id_rol" id="fk_id_rol" required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition text-slate-800 bg-slate-50/50 focus:bg-white cursor-pointer">
                        <option value="">-- Seleccionar Rol --</option>
                        @foreach ($roles as $rol)
                        <option value="{{ $rol->id_rol }}" {{ old('fk_id_rol') == $rol->id_rol ? 'selected' : '' }}>
                            {{ $rol->nombre }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Botón de Registro -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-sky-600 hover:bg-sky-700 active:scale-[0.99] text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                        Guardar y Registrar Usuario
                    </button>
                </div>
            </form>

        </div>
    </main>

    <footer class="text-center py-4 text-xs text-slate-400">
        E.P.E.P. N° 436 "Simón Bolívar" - Formosa
    </footer>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePassword');
        const eyeOpen = document.getElementById('iconEyeOpen');
        const eyeClosed = document.getElementById('iconEyeClosed');

        if (!passwordInput || !toggleBtn) return;

        toggleBtn.addEventListener('click', function () {
            const mostrar = passwordInput.type === 'password';
            passwordInput.type = mostrar ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', mostrar);
            eyeClosed.classList.toggle('hidden', !mostrar);
        });
    });
</script>
</body>

</html>