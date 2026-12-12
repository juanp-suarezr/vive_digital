<template>
    <Head :title="`Editar Punto - ${punto.nombre}`" />

    <AuthenticatedLayout :breadCrumbLinks="breadcrumbLinks">
        <template #header>
            Editar Punto Vive Digital — {{ punto.nombre }}
        </template>

        <form @submit.prevent="submit" class="space-y-6 max-w-5xl">
            <!-- Datos del Punto -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Información del Punto Vive Digital
                        </h3>
                        <p class="text-xs text-gray-500">ID #{{ punto.id }} — Código actual: {{ punto.code }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Link
                            :href="route('admin.puntos.show', punto.id)"
                            class="inline-flex items-center px-3 py-2 bg-azul hover:bg-sky-800 text-white text-xs font-semibold uppercase tracking-wider rounded-md"
                        >
                            Ver estadísticas
                        </Link>
                        <SecondaryLink :href="route('admin.puntos.index')">
                            Regresar
                        </SecondaryLink>
                    </div>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <InputLabel for="nombre" value="Nombre oficial del Punto Vive Digital *" />
                        <TextInput
                            id="nombre"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.nombre"
                            required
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
                            required
                        />
                        <InputError class="mt-1" :message="form.errors.code" />
                    </div>

                    <div>
                        <InputLabel for="identificador_politicas" value="Identificador para políticas públicas" />
                        <TextInput
                            id="identificador_politicas"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.identificador_politicas"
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
                            required
                        />
                        <InputError class="mt-1" :message="form.errors.sector" />
                    </div>
                </div>
            </div>

            <!-- Operador y Estado -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                        Usuario Operador y Estado de Operación
                    </h3>
                    <p class="text-xs text-gray-500">
                        Bloquear el operador deshabilita su inicio de sesión y oculta este punto en los formularios de Registro y Satisfacción.
                    </p>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel for="id_user" value="Usuario operador asignado" />
                        <select
                            id="id_user"
                            v-model="form.id_user"
                            @change="syncEstadoOperador"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Sin usuario operador</option>
                            <option v-for="u in usuarios" :key="u.id" :value="u.id">
                                {{ u.name }} ({{ u.email }}) — {{ u.estado }}
                                {{ u.asignado_otro ? '• Asignado a otro punto' : '' }}
                            </option>
                        </select>
                        <InputError class="mt-1" :message="form.errors.id_user" />
                    </div>

                    <div v-if="form.id_user">
                        <InputLabel for="estado_operador" value="Estado del operador / punto" />
                        <select
                            id="estado_operador"
                            v-model="form.estado_operador"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="Activo">Activo (visible en registro y satisfacción)</option>
                            <option value="Bloqueado">Bloqueado (oculto en registro y satisfacción)</option>
                        </select>
                        <InputError class="mt-1" :message="form.errors.estado_operador" />
                    </div>
                </div>
            </div>

            <!-- Perfil público -->
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <div class="bg-gray-100 border-b py-3 px-5 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Información Pública de Contacto
                        </h3>
                        <p class="text-xs text-gray-500">
                            Para gestionar el banner, ofertas o eventos del punto, utiliza el módulo «Editar información».
                        </p>
                    </div>
                    <Link
                        :href="`/perfil?search=${punto.id}`"
                        class="text-xs font-semibold text-azul hover:underline"
                    >
                        Ir a Editar información →
                    </Link>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel for="perfil_telefono" value="Teléfono fijo" />
                        <TextInput id="perfil_telefono" type="text" class="mt-1 block w-full" v-model="form.perfil_telefono" />
                        <InputError class="mt-1" :message="form.errors.perfil_telefono" />
                    </div>

                    <div>
                        <InputLabel for="perfil_celular" value="Teléfono celular" />
                        <TextInput id="perfil_celular" type="text" class="mt-1 block w-full" v-model="form.perfil_celular" />
                        <InputError class="mt-1" :message="form.errors.perfil_celular" />
                    </div>

                    <div>
                        <InputLabel for="perfil_email" value="Correo de contacto" />
                        <TextInput id="perfil_email" type="text" class="mt-1 block w-full" v-model="form.perfil_email" />
                        <InputError class="mt-1" :message="form.errors.perfil_email" />
                    </div>

                    <div>
                        <InputLabel for="perfil_facebook" value="Facebook" />
                        <TextInput id="perfil_facebook" type="text" class="mt-1 block w-full" v-model="form.perfil_facebook" />
                        <InputError class="mt-1" :message="form.errors.perfil_facebook" />
                    </div>

                    <div>
                        <InputLabel for="perfil_instagram" value="Instagram" />
                        <TextInput id="perfil_instagram" type="text" class="mt-1 block w-full" v-model="form.perfil_instagram" />
                        <InputError class="mt-1" :message="form.errors.perfil_instagram" />
                    </div>

                    <div>
                        <InputLabel for="perfil_twitter" value="Twitter / X" />
                        <TextInput id="perfil_twitter" type="text" class="mt-1 block w-full" v-model="form.perfil_twitter" />
                        <InputError class="mt-1" :message="form.errors.perfil_twitter" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel for="perfil_descripcion" value="Descripción pública (máx. 300 caracteres)" />
                        <textarea
                            id="perfil_descripcion"
                            v-model="form.perfil_descripcion"
                            rows="3"
                            maxlength="300"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        ></textarea>
                        <div class="text-xs text-gray-400 mt-1 text-right">
                            {{ (form.perfil_descripcion || '').length }} / 300 caracteres
                        </div>
                        <InputError class="mt-1" :message="form.errors.perfil_descripcion" />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <SecondaryLink :href="route('admin.puntos.index')">
                    Cancelar
                </SecondaryLink>
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Guardar Cambios
                </PrimaryButton>
            </div>
        </form>
    </AuthenticatedLayout>
</template>

<script setup>
import { inject } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryLink from "@/Components/SecondaryLink.vue";
import TextInput from "@/Components/TextInput.vue";

const swal = inject("$swal");

const props = defineProps({
    punto: { type: Object, required: true },
    usuarios: { type: Array, default: () => [] },
});

const breadcrumbLinks = [
    { url: "/admin-puntos", text: "Puntos Vive Digital" },
    { url: "", text: `Editar — ${props.punto.nombre}` },
];

const form = useForm({
    nombre: props.punto.nombre ?? "",
    code: props.punto.code ?? "",
    direccion: props.punto.direccion ?? "",
    sector: props.punto.sector ?? "",
    identificador_politicas: props.punto.identificador_politicas ?? "",
    id_user: props.punto.id_user ?? "",
    estado_operador: props.punto.usuario?.estado ?? "Activo",
    perfil_descripcion: props.punto.perfil?.descripcion ?? "",
    perfil_telefono: props.punto.perfil?.telefono ?? "",
    perfil_celular: props.punto.perfil?.celular ?? "",
    perfil_email: props.punto.perfil?.email ?? "",
    perfil_instagram: props.punto.perfil?.instagram ?? "",
    perfil_facebook: props.punto.perfil?.facebook ?? "",
    perfil_twitter: props.punto.perfil?.twitter ?? "",
});

const syncEstadoOperador = () => {
    const selected = props.usuarios.find((u) => u.id == form.id_user);
    if (selected) {
        form.estado_operador = selected.estado;
    }
};

const submit = () => {
    form.patch(route("admin.puntos.update", props.punto.id), {
        onSuccess: () => {
            swal({
                title: "Registro Actualizado",
                text: "La información del Punto Vive Digital se actualizó exitosamente.",
                icon: "success",
            });
        },
    });
};
</script>
