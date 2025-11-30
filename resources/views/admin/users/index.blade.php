<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración - Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Botón para crear usuario -->
                    <div class="mb-6 text-center">
                        <a href="{{ route('admin.users.create') }}" 
                           style="display: inline-block; background-color: #2563eb; color: white; font-weight: bold; padding: 12px 24px; border-radius: 8px; text-decoration: none; border: 2px solid #1d4ed8; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            👤 Crear Nuevo Usuario
                        </a>
                    </div>

                    <!-- Mensajes -->
                    @if (session('success'))
                        <div style="background-color: #d1fae5; border: 1px solid #10b981; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div style="background-color: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Tabla de usuarios -->
                    @if ($users->count() > 0)
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #f8fafc;">
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">ID</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Nombre</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Email</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Rol</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Imágenes</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Registro</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr style="border-bottom: 1px solid #e2e8f0;">
                                            <td style="padding: 12px;">{{ $user->id }}</td>
                                            <td style="padding: 12px;">{{ $user->name }}</td>
                                            <td style="padding: 12px;">{{ $user->email }}</td>
                                            <td style="padding: 12px;">
                                                <span style="display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; 
                                                   {{ $user->role === 'admin' ? 'background-color: #fef3c7; color: #92400e;' : 'background-color: #dbeafe; color: #1e40af;' }}">
                                                    {{ $user->role }}
                                                </span>
                                            </td>
                                            <td style="padding: 12px; text-align: center;">{{ $user->images_count }}</td>
                                            <td style="padding: 12px;">{{ $user->created_at->format('d/m/Y') }}</td>
                                            <td style="padding: 12px;">
                                                <div style="display: flex; gap: 8px;">
                                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                                       style="display: inline-block; background-color: #f59e0b; color: white; font-weight: bold; padding: 6px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #d97706; font-size: 12px;">
                                                        ✏️ Editar
                                                    </a>
                                                    
                                                    @if ($user->id !== Auth::id())
                                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    style="display: inline-block; background-color: #ef4444; color: white; font-weight: bold; padding: 6px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #dc2626; font-size: 12px; cursor: pointer;"
                                                                    onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                                🗑️ Eliminar
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span style="color: #6b7280; font-size: 12px;">Tú</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div style="text-align: center; padding: 40px; background-color: #f8fafc; border-radius: 8px;">
                            <p style="color: #6b7280; font-size: 18px; margin-bottom: 8px;">No hay usuarios registrados.</p>
                            <p style="color: #9ca3af;">Crea el primer usuario haciendo clic en el botón de arriba.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
