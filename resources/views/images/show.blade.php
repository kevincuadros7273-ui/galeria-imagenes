<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles de la Imagen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-lg font-semibold">{{ $image->original_name }}</h3>
                            <p class="text-gray-600">Subida el {{ $image->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <a href="{{ route('images.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Volver a la Galería
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Imagen -->
                        <div>
                            <img src="{{ asset('storage/' . $image->file_path) }}" 
                                 alt="{{ $image->original_name }}"
                                 class="w-full h-auto rounded-lg shadow-md">
                        </div>

                        <!-- Información -->
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold mb-2">Información de la Imagen</h4>
                                <div class="space-y-2 text-sm">
                                    <p><strong>Nombre original:</strong> {{ $image->original_name }}</p>
                                    <p><strong>Nombre en servidor:</strong> {{ $image->filename }}</p>
                                    <p><strong>Tamaño:</strong> {{ number_format($image->file_size / 1024, 2) }} KB</p>
                                    <p><strong>Tipo MIME:</strong> {{ $image->mime_type }}</p>
                                    <p><strong>Subida:</strong> {{ $image->created_at->format('d/m/Y H:i') }}</p>
                                    
                                    @if (Auth::user()->role === 'admin')
                                        <p><strong>Usuario:</strong> {{ $image->user->name }} ({{ $image->user->email }})</p>
                                    @endif
                                </div>
                            </div>

                           <!-- Botones de acción -->
<div class="flex space-x-2">
    <a href="{{ asset('storage/' . $image->file_path) }}" 
       target="_blank"
       style="display: inline-block; background-color: #10b981; color: white; font-weight: bold; padding: 10px 20px; border-radius: 6px; text-decoration: none; border: 2px solid #059669;">
        🔍 Ver Original
    </a>
    
    <form action="{{ route('images.destroy', $image) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" 
                style="display: inline-block; background-color: #ef4444; color: white; font-weight: bold; padding: 10px 20px; border-radius: 6px; text-decoration: none; border: 2px solid #dc2626; cursor: pointer;"
                onclick="return confirm('¿Estás seguro de eliminar esta imagen?')">
            🗑️ Eliminar
        </button>
    </form>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>