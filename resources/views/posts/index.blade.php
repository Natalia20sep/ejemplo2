@extends('plantillas.base')

@section('titulo')
    Posts
@endsection

@section('cabecera')
    Posts Al-Andalus
@endsection

@section('contenido')
    <!-- Botón Crear -->
    <div class="mb-6 flex justify-end">
        <a href="{{ route('posts.create') }}"
            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
            <i class="fa-solid fa-plus mr-2"></i>
            Crear Post
        </a>
    </div>

    <!-- Grid de Posts -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($posts as $item)
            <!-- Card de ejemplo -->
            <article @class([
                'bg-white rounded-lg shadow-lg overflow-hidden',
                'md:col-span-2' => $loop->first,
            ])>

                <!-- Imagen -->
                <img src="{{ Storage::url($item->imagen) }}" alt="Imagen del post" class="w-full h-48 object-cover">

                <!-- Contenido de la Card -->
                <div class="p-4">

                    <!-- Título -->
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        {{ $item->titulo }}
                    </h3>

                    <!-- Estado -->
                    <span @class([
                        'inline-block text-sm font-semibold px-3 py-1 rounded-full mb-3',
                        'bg-green-100 text-green-800' => $item->estado == 'Publicado',
                        'bg-red-100 text-red-800' => $item->estado == 'Borrador',
                    ])>
                        {{ $item->estado }}
                    </span>

                    <!-- Contenido -->
                    <p class="text-gray-600 mb-4">
                        {{ $item->contenido }}
                    </p>

                    <!-- Fechas -->
                    <div class="text-sm text-gray-500 mb-4">
                        <p>
                            <i class="fa-solid fa-calendar-plus mr-1"></i>
                            {{ $item->created_at->diffForHumans() }}
                        </p>

                        <p>
                            <i class="fa-solid fa-calendar-check mr-1"></i>
                            {{ $item->updated_at->diffForHumans() }}
                        </p>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-between gap-2">

                        <!-- Editar -->
                        <a href="{{ route('posts.edit', 1) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-center flex-1">
                            <i class="fa-solid fa-pen-to-square mr-1"></i>
                            Editar
                        </a>

                        <!-- Borrar -->
                        <form action="{{ route('posts.destroy', 1) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg w-full">
                                <i class="fa-solid fa-trash mr-1"></i>
                                Borrar
                            </button>
                        </form>

                    </div>

                </div>

            </article>
        @endforeach

    </div>

    <div class="mt-1">
        {{ $posts->links() }}
    </div>
@endsection

@section('alertas')
@endsection
