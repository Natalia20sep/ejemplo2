@extends('plantillas.base')

@section('titulo')
    Crear Post
@endsection

@section('cabecera')
    Crear Post Al-Andalus
@endsection

@section('contenido')
    <div class="bg-white p-6 rounded-lg shadow-lg">

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <!-- Título -->
            <div class="mb-4">
                <label for="titulo" class="block text-gray-700 font-bold mb-2">
                    Título
                </label>

                <input type="text" name="titulo" id="titulo"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('titulo') }}">
                <x-error nombreError="titulo" />
            </div>

            <!-- Contenido -->
            <div class="mb-4">
                <label for="contenido" class="block text-gray-700 font-bold mb-2">
                    Contenido
                </label>

                <textarea name="contenido" id="contenido" rows="5"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('contenido') }}<x-error nombreError="contenido"/></textarea>
            </div>

            <!-- Estado -->
            <div class="mb-4">
                <label for="estado" class="block text-gray-700 font-bold mb-2">
                    Estado
                </label>

                <select name="estado" id="estado"
                    class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="Publicado" {{ old('estado') == 'Publicado' ? 'selected' : '' }}>
                        Publicado
                    </option>

                    <option value="Borrador" {{ old('estado') == 'Borrador' ? 'selected' : '' }}>
                        Borrador
                    </option>

                </select>
                <x-error nombreError="estado" />
            </div>

            <!-- Imagen -->
            <div class="mb-6">

                <label for="imagen" class="block text-gray-700 font-bold mb-2">
                    Imagen
                </label>
                <div class="w-full h-96 bg-gray-100 rounded-b-lg relative">
                    <input type="file" name="imagen" id="imagen" class="hidden">
                    <label for="imagen"
                        class="text-white bg-black rounded-lg p-2 font-semibold absolute bottom-2 right-2">SUBIR</label>
                    <img src="" class="w-full h-full object-cover" id="preview">
                </div>
                <x-error nombreError="imagen" />
            </div>

            <!-- Botones -->
            <div class="flex justify-between">

                <a href="{{ route('posts.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Volver
                </a>

                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                    <i class="fa-solid fa-save mr-2"></i>
                    Guardar
                </button>

            </div>

        </form>

    </div>
    <script>
        const input = document.getElementById('imagen');
        const preview = document.getElementById('preview');

        input.addEventListener('change', function() {
            const reader = new FileReader();

            reader.onload = function() {
                preview.src = reader.result;
            };

            reader.readAsDataURL(input.files[0]);
        });
    </script>
@endsection

@section('alertas')
@endsection
