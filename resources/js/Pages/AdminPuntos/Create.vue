<template>
    <Head title="Agregar Punto Vive Digital" />

    <AuthenticatedLayout :breadCrumbLinks="breadcrumbLinks">
        <template #header>
            Nuevo Punto Vive Digital
        </template>

        <form @submit.prevent="submit" class="space-y-6 max-w-5xl">
            <!-- Sección 1: Información del Punto -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                            1. Datos del Centro Tecnológico Vive Digital
                        </h3>
                        <p class="text-xs text-gray-500">
                            Se registrará automáticamente en la plataforma y quedará listo para operar.
                        </p>
                    </div>
                    <SecondaryLink :href="route('admin.puntos.index')">
                        Regresar
                    </SecondaryLink>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <InputLabel for="nombre" value="Nombre oficial del Punto Vive Digital *" />
                        <TextInput
                            id="nombre"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.nombre"
                            placeholder="Ej: Punto Vive Digital El Poblado"
                            required
                            autofocus
                        />
                        <InputError class="mt-1" :message="form.errors.nombre" />
                    </div>

                    <div>
                        <InputLabel for="code" value="Código único del punto *" />
                        <TextInput
                            id="code"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.code"
                            placeholder="Ej: PVD_POBLADO"
                            required
                        />
                        <p class="text-xs text-gray-400 mt-1">
                            Identificador único utilizado en el formulario de registro ciudadano.
                        </p>
                        <InputError class="mt-1" :message="form.errors.code" />
                    </div>

                    <div>
                        <InputLabel for="identificador_politicas" value="Identificador para políticas públicas (opcional)" />
                        <TextInput
                            id="identificador_politicas"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.identificador_politicas"
                            placeholder="Si se omite, usará el código del punto"
                        />
                        <InputError class="mt-1" :message="form.errors.identificador_politicas" />
                    </div>

                    <div>
                        <InputLabel for="direccion" value="Dirección *" />
                        <TextInput
                            id="direccion"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.direccion"
                            placeholder="Ej: Carrera 7 # 18-55"
                            required
                        />
                        <InputError class="mt-1" :message="form.errors.direccion" />
                    </div>

                    <div>
                        <InputLabel for="sector" value="Sector / Barrio / Comuna *" />
                        <TextInput
                            id="sector"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.sector"
                            placeholder="Ej: Comuna El Poblado"
                            required
                        />
                        <InputError class="mt-1" :message="form.errors.sector" />
                    </div>
                </div>
            </div>

            <!-- Sección 2: Usuario Operador Asociado -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                        2. Usuario Operador del Punto (Rol Punto)
                    </h3>
                    <p class="text-xs text-gray-500">
                        Crea el usuario operador automáticamente con rol «Punto» o vincula una cuenta existente.
                    </p>
                </div>

                <div class="p-5">
                    <!-- Selector de modo -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                        <label
                            class="flex items-start gap-3 p-3.5 rounded-lg border-2 cursor-pointer transition"
                            :class="
                                form.modo_usuario === 'nuevo'
                                    ? 'border-azul bg-sky-50'
                                    : 'border-gray-200 hover:bg-gray-50'
                            "
                        >
                            <input
                                type="radio"
                                value="nuevo"
                                v-model="form.modo_usuario"
                                class="mt-1 text-azul focus:ring-azul"
                            />
                            <div>
                                <div class="font-semibold text-sm text-gray-900">
                                    Crear nuevo usuario operador
                                </div>
                                <div class="text-xs text-gray-500">
                                    Crea la cuenta con rol «Punto» y la vincula automáticamente.
                                </div>
                            </div>
                        </label>

                        <label
                            class="flex items-start gap-3 p-3.5 rounded-lg border-2 cursor-pointer transition"
                            :class="
                                form.modo_usuario === 'existente'
                                    ? 'border-azul bg-sky-50'
                                    : 'border-gray-200 hover:bg-gray-50'
                            "
                        >
                            <input
                                type="radio"
                                value="existente"
                                v-model="form.modo_usuario"
                                class="mt-1 text-azul focus:ring-azul"
                            />
                            <div>
                                <div class="font-semibold text-sm text-gray-900">
                                    Asociar usuario existente
                                </div>
                                <div class="text-xs text-gray-500">
                                    Vincula un usuario ya creado en Configuración › Usuarios.
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Campos Nuevo Usuario -->
                    <div v-if="form.modo_usuario === 'nuevo'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="user_name" value="Nombre del usuario operador *" />
                            <TextInput
                                id="user_name"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.user_name"
                                placeholder="Ej: PVD El Poblado"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.user_name" />
                        </div>

                        <div>
                            <InputLabel for="user_email" value="Correo electrónico de acceso *" />
                            <TextInput
                                id="user_email"
                                type="email"
                                class="mt-1 block w-full"
                                v-model="form.user_email"
                                placeholder="pvd.poblado@pereira.gov.co"
                                required
                            />
                            <InputError class="mt-1" :message="form.errors.user_email" />
                        </div>

                        <div>
                            <InputLabel for="user_password" value="Contraseña *" />
                            <TextInput
                                id="user_password"
                                type="password"
                                class="mt-1 block w-full"
                                v-model="form.user_password"
                                required
                                autocomplete="new-password"
                            />
                            <InputError class="mt-1" :message="form.errors.user_password" />
                        </div>

                        <div>
                            <InputLabel for="user_password_confirmation" value="Confirmar contraseña *" />
                            <TextInput
                                id="user_password_confirmation"
                                type="password"
                                class="mt-1 block w-full"
                                v-model="form.user_password_confirmation"
                                required
                                autocomplete="new-password"
                            />
                            <InputError class="mt-1" :message="form.errors.user_password_confirmation" />
                        </div>

                        <div>
                            <InputLabel for="user_estado" value="Estado inicial del operador *" />
                            <select
                                id="user_estado"
                                v-model="form.user_estado"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="Activo">Activo (visible en registro y satisfacción)</option>
                                <option value="Bloqueado">Bloqueado (oculto hasta activación)</option>
                            </select>
                            <InputError class="mt-1" :message="form.errors.user_estado" />
                        </div>
                    </div>

                    <!-- Selector Usuario Existente -->
                    <div v-else>
                        <InputLabel for="id_user" value="Seleccionar usuario operador *" />
                        <select
                            id="id_user"
                            v-model="form.id_user"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option disabled value="">Seleccione un usuario</option>
                            <option v-for="u in usuarios" :key="u.id" :value="u.id">
                                {{ u.name }} ({{ u.email }}) — {{ u.estado }}
                                {{ u.roles.length ? `[${u.roles.join(', ')}]` : '' }}
                                {{ u.asignado ? '• Ya asignado a otro punto' : '• Disponible' }}
                            </option>
                        </select>
                        <InputError class="mt-1" :message="form.errors.id_user" />
                    </div>
                </div>
            </div>

            <!-- Sección 3: Información Inicial del Perfil Público -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                        3. Perfil Público Inicial (Opcional)
                    </h3>
                    <p class="text-xs text-gray-500">
                        Se crea automáticamente el registro en «Editar información» para que puedas cargar el banner, ofertas y eventos.
                    </p>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel for="perfil_telefono" value="Teléfono fijo" />
                        <TextInput
                            id="perfil_telefono"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.perfil_telefono"
                            placeholder="Ej: 6063248000"
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_telefono" />
                    </div>

                    <div>
                        <InputLabel for="perfil_celular" value="Teléfono celular" />
                        <TextInput
                            id="perfil_celular"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.perfil_celular"
                            placeholder="Ej: 3150000000"
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_celular" />
                    </div>

                    <div>
                        <InputLabel for="perfil_email" value="Correo público de contacto" />
                        <TextInput
                            id="perfil_email"
                            type="email"
                            class="mt-1 block w-full"
                            v-model="form.perfil_email"
                            placeholder="contacto.punto@pereira.gov.co"
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_email" />
                    </div>

                    <div>
                        <InputLabel for="perfil_facebook" value="Facebook" />
                        <TextInput
                            id="perfil_facebook"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.perfil_facebook"
                            placeholder="https://facebook.com/..."
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_facebook" />
                    </div>

                    <div>
                        <InputLabel for="perfil_instagram" value="Instagram" />
                        <TextInput
                            id="perfil_instagram"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.perfil_instagram"
                            placeholder="@vivedigitalpereira"
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_instagram" />
                    </div>

                    <div>
                        <InputLabel for="perfil_twitter" value="Twitter / X" />
                        <TextInput
                            id="perfil_twitter"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.perfil_twitter"
                            placeholder="@vivedigitalpereira"
                        />
                        <InputError class="mt-1" :message="form.errors.perfil_twitter" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel for="perfil_descripcion" value="Descripción pública del punto (máx. 300 caracteres)" />
                        <textarea
                            id="perfil_descripcion"
                            v-model="form.perfil_descripcion"
                            rows="3"
                            maxlength="300"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Descripción breve de los servicios y horarios del Centro Tecnológico Vive Digital..."
                        ></textarea>
                        <div class="text-xs text-gray-400 mt-1 text-right">
                            {{ (form.perfil_descripcion || '').length }} / 300 caracteres
                        </div>
                        <InputError class="mt-1" :message="form.errors.perfil_descripcion" />
                    </div>
                </div>
            </div>

            <!-- Botones finales -->
            <div class="flex items-center justify-end gap-3">
                <SecondaryLink :href="route('admin.puntos.index')">
                    Cancelar
                </SecondaryLink>
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Registrar Punto Vive Digital
                </PrimaryButton>
            </div>
        </form>
    </AuthenticatedLayout>
</template>

<script setup>
import { inject } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryLink from "@/Components/SecondaryLink.vue";
import TextInput from "@/Components/TextInput.vue";

const swal = inject("$swal");

defineProps({
    usuarios: {
        type: Array,
        default: () => [],
    },
});

const breadcrumbLinks = [
    { url: "/admin-puntos", text: "Puntos Vive Digital" },
    { url: "", text: "Agregar Punto" },
];

const form = useForm({
    nombre: "",
    code: "",
    direccion: "",
    sector: "",
    identificador_politicas: "",
    modo_usuario: "nuevo",
    user_name: "",
    user_email: "",
    user_password: "",
    user_password_confirmation: "",
    user_estado: "Activo",
    id_user: "",
    perfil_descripcion: "",
    perfil_telefono: "",
    perfil_celular: "",
    perfil_email: "",
    perfil_instagram: "",
    perfil_facebook: "",
    perfil_twitter: "",
});

const submit = () => {
    form.post(route("admin.puntos.store"), {
        onSuccess: () => {
            swal({
                title: "Punto Vive Digital Creado",
                text: "El punto, su operador y su perfil inicial fueron registrados correctamente.",
                icon: "success",
            });
        },
    });
};
</script>
