<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div style="margin-bottom: 20px;">
                            <label for="name" style="display: block; font-weight: bold; margin-bottom: 8px; color: #374151;">Nombre</label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $user->name) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;"
                                   required>
                            @error('name')
                                <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="email" style="display: block; font-weight: bold; margin-bottom: 8px; color: #374151;">Email</label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   value="{{ old('email', $user->email) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;"
                                   required>
                            @error('email')
                                <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="password" style="display: block; font-weight: bold; margin-bottom: 8px; color: #374151;">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;">
                            @error('password')
                                <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="password_confirmation" style="display: block; font-weight: bold; margin-bottom: 8px; color: #374151;">Confirmar Nueva Contraseña</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="role" style="display: block; font-weight: bold; margin-bottom: 8px; color: #374151;">Rol</label>
                            <select name="role" 
                                    id="role"
                                    style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;"
                                    required>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Usuario</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                            @error('role')
                                <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                            <a href="{{ route('admin.users.index') }}" 
                               style="display: inline-block; background-color: #6b7280; color: white; font-weight: bold; padding: 12px 24px; border-radius: 6px; text-decoration: none; border: 1px solid #4b5563;">
                                ← Volver
                            </a>
                            
                            <button type="submit" 
                                    style="display: inline-block; background-color: #3b82f6; color: white; font-weight: bold; padding: 12px 24px; border-radius: 6px; text-decoration: none; border: 1px solid #1d4ed8; cursor: pointer;">
                                💾 Actualizar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>