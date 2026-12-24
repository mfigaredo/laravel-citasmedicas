<x-admin-layout
    title="Pacientes | Citas"
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Pacientes',
            'href' => route('admin.patients.index'),
        ],
        [
            'name' => 'Editar',
        ],
    ]"
>

    <x-wire-card>
        <form action="{{route('admin.patients.update', $user)}}" method="post" class="" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="space-y-4">

                <div class="grid lg:grid-cols-2 gap-4">

                    <x-wire-input 
                        name="name"
                        label="Nombre"
                        required
                        :value="old('name', $user->name)"
                        placeholder="Ingrese el nombre de usuario"
                    />
                    <x-wire-input 
                        name="email"
                        label="Correo Electrónico"
                        type="email"
                        required
                        :value="old('email', $user->email)"
                        placeholder="Ingrese el correo electrónico del usuario"
                    />
                    <x-wire-input 
                        name="password"
                        label="Contraseña"
                        type="password"
                        
                        {{-- :value="old('password')" --}}
                        placeholder="Ingrese la contraseña del usuario"
                    />
                    <x-wire-input 
                        name="password_confirmation"
                        label="Confirmar contraseña"
                        type="password"
                        
                        {{-- :value="old('password_confirmation')" --}}
                        placeholder="Confirmar la contraseña del usuario"
                    />
                    {{-- DNI --}}
                    <x-wire-input 
                        name="dni"
                        label="DNI"
                        type="text"
                        required
                        :value="old('dni', $user->dni)"
                        placeholder="Ingrese el DNI del usuario"
                    />
                    {{-- Phone --}}
                    <x-wire-input 
                        name="phone"
                        label="Teléfono"
                        type="text"
                        :value="old('phone', $user->phone)"
                        placeholder="Ingrese el Teléfono del usuario"
                    />
                </div>
    
                {{-- Address --}}
                <x-wire-input 
                    name="address"
                    label="Domicilio"
                    type="text"
                    :value="old('address', $user->address)"
                    placeholder="Ingrese el Domicilio del usuario"
                />
                
                {{-- Role --}}
                <x-wire-native-select
                    label="Rol"
                    name="role_id"
                    >
                    <option value="">Seleccione un rol</option>
                    @foreach ($roles as $role)
                        <option value="{{$role->id}}"
                        @selected(old('role_id', $user->roles->first()->id) == $role->id)
                        >
                            {{$role->name}}
                        </option>
                    @endforeach
                </x-wire-native-select>

                <div class="flex justify-end">
                    <x-wire-button
                        type="submit" 
                    >   <i class="fa fa-solid fa-save"></i>
                        Actualizar
                    </x-wire-button>
                </div>

            </div>


        </form>
    </x-wire-card>

</x-admin-layout>