<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Galería de Imágenes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<!-- Botón simple y visible -->
<div class="mb-6 text-center">
    <a href="{{ route('images.create') }}" 
       style="display: inline-block; background-color: #2563eb; color: white; font-weight: bold; padding: 12px 24px; border-radius: 8px; text-decoration: none; border: 2px solid #1d4ed8; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        ➕ Subir Nueva Imagen
    </a>
</div>

                    <!-- Mensajes de éxito -->
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Grid de imágenes -->
                    @if ($images->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach ($images as $image)
                                <div class="border rounded-lg p-4">
                                    <img src="{{ asset('storage/' . $image->file_path) }}" 
                                         alt="{{ $image->original_name }}"
                                         class="w-full h-48 object-cover mb-2">
                                    
                                    <div class="text-sm text-gray-600">
                                        <p><strong>Nombre:</strong> {{ $image->original_name }}</p>
                                        <p><strong>Tamaño:</strong> {{ number_format($image->file_size / 1024, 2) }} KB</p>
                                        <p><strong>Subido:</strong> {{ $image->created_at->format('d/m/Y H:i') }}</p>
                                        
                                        @if (Auth::user()->role === 'admin')
                                            <p><strong>Usuario:</strong> {{ $image->user->name }}</p>
                                        @endif
                                    </div>

                                    <div class="mt-2 flex space-x-2">
    <a href="{{ route('images.show', $image) }}" 
       style="display: inline-block; background-color: #10b981; color: white; font-weight: bold; padding: 6px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #059669; font-size: 12px;">
        👁️ Ver
    </a>
    
    <form action="{{ route('images.destroy', $image) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" 
                style="display: inline-block; background-color: #ef4444; color: white; font-weight: bold; padding: 6px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #dc2626; font-size: 12px; cursor: pointer;"
                onclick="return confirm('¿Estás seguro de eliminar esta imagen?')">
            🗑️ Eliminar
        </button>
    </form>
</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-lg mb-2">No hay imágenes en tu galería.</p>
                            <p class="text-gray-400">¡Haz clic en "Subir Nueva Imagen" para comenzar!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>