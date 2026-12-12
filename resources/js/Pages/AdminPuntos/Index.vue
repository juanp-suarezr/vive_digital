<template>
    <Head title="Administrar Puntos Vive Digital" />

    <AuthenticatedLayout :breadCrumbLinks="breadcrumbLinks">
        <template #header>
            Administración de Puntos Vive Digital
        </template>

        <!-- Tarjetas KPI globales (estética coherente con Dashboard) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <!-- Total Puntos -->
            <div
                class="flex flex-col justify-between px-6 py-6 bg-white border-[#e1e5ea] border-2 rounded-xl shadow-sm hover:shadow-xl hover:text-white hover:bg-gradient-to-br hover:from-primary hover:to-secondary transition duration-300 group"
            >
                <div class="flex items-center justify-between">
                    <div class="p-3 bg-gray-200 rounded-xl bg-opacity-50 group-hover:bg-white/20">
                        <BuildingOffice2Icon class="h-6 w-6 text-azul group-hover:text-white" />
                    </div>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-gray-100">
                        Puntos Vive Digital
                    </span>
                </div>
                <div class="mt-5">
                    <h2 class="text-4xl font-bold text-gray-800 group-hover:text-white">
                        {{ resumen.total_puntos }}
                    </h2>
                    <div class="flex flex-wrap gap-2 mt-2 text-xs font-semibold">
                        <span class="px-2 py-0.5 rounded bg-lime-500 text-white">
                            {{ resumen.puntos_activos }} Activos
                        </span>
                        <span class="px-2 py-0.5 rounded bg-red-500 text-white">
                            {{ resumen.puntos_bloqueados }} Bloqueados
                        </span>
                        <span
                            v-if="resumen.puntos_sin_usuario > 0"
                            class="px-2 py-0.5 rounded bg-amber-500 text-white"
                        >
                            {{ resumen.puntos_sin_usuario }} Sin operador
                        </span>
                    </div>
                </div>
            </div>

            <!-- Total Registrados -->
            <div
                class="flex flex-col justify-between px-6 py-6 bg-white border-[#e1e5ea] border-2 rounded-xl shadow-sm hover:shadow-xl hover:text-white hover:bg-gradient-to-br hover:from-primary hover:to-secondary transition duration-300 group"
            >
                <div class="flex items-center justify-between">
                    <div class="p-3 bg-gray-200 rounded-xl bg-opacity-50 group-hover:bg-white/20">
                        <ClipboardDocumentListIcon class="h-6 w-6 text-azul group-hover:text-white" />
                    </div>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-gray-100">
                        Total Registrados
                    </span>
                </div>
                <div class="mt-5">
                    <h2 class="text-4xl font-bold text-gray-800 group-hover:text-white">
                        {{ formatNumber(resumen.total_registrados) }}
                    </h2>
                    <p class="text-xs text-gray-500 group-hover:text-gray-100 mt-1">
                        Asistencias registradas en toda la red
                    </p>
                </div>
            </div>

            <!-- Ofertas Educativas -->
            <div
                class="flex flex-col justify-between px-6 py-6 bg-white border-[#e1e5ea] border-2 rounded-xl shadow-sm hover:shadow-xl hover:text-white hover:bg-gradient-to-br hover:from-primary hover:to-secondary transition duration-300 group"
            >
                <div class="flex items-center justify-between">
                    <div class="p-3 bg-gray-200 rounded-xl bg-opacity-50 group-hover:bg-white/20">
                        <AcademicCapIcon class="h-6 w-6 text-azul group-hover:text-white" />
                    </div>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-gray-100">
                        Ofertas Educativas
                    </span>
                </div>
                <div class="mt-5">
                    <h2 class="text-4xl font-bold text-gray-800 group-hover:text-white">
                        {{ formatNumber(resumen.total_ofertas) }}
                    </h2>
                    <p class="text-xs text-gray-500 group-hover:text-gray-100 mt-1">
                        {{ resumen.ofertas_activas }} ofertas activas actualmente
                    </p>
                </div>
            </div>

            <!-- Certificados y Satisfacción -->
            <div
                class="flex flex-col justify-between px-6 py-6 bg-white border-[#e1e5ea] border-2 rounded-xl shadow-sm hover:shadow-xl hover:text-white hover:bg-gradient-to-br hover:from-primary hover:to-secondary transition duration-300 group"
            >
                <div class="flex items-center justify-between">
                    <div class="p-3 bg-gray-200 rounded-xl bg-opacity-50 group-hover:bg-white/20">
                        <CheckBadgeIcon class="h-6 w-6 text-azul group-hover:text-white" />
                    </div>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-gray-100">
                        Certificados y Encuestas
                    </span>
                </div>
                <div class="mt-5">
                    <h2 class="text-4xl font-bold text-gray-800 group-hover:text-white">
                        {{ formatNumber(resumen.total_certificados) }}
                    </h2>
                    <p class="text-xs text-gray-500 group-hover:text-gray-100 mt-1">
                        Certificados • {{ formatNumber(resumen.total_satisfacciones) }} encuestas de satisfacción
                    </p>
                </div>
            </div>
        </div>

        <!-- Sección de Gráficas Comparativas -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-semibold text-gray-700 flex items-center gap-2">
                    <ChartBarIcon class="h-5 w-5 text-azul" />
                    Estadísticas Comparativas por Punto Vive Digital
                </h3>
                <button
                    type="button"
                    @click="mostrarGraficas = !mostrarGraficas"
                    class="text-xs font-semibold text-azul hover:underline bg-white px-3 py-1.5 rounded-lg border border-gray-300 shadow-sm"
                >
                    {{ mostrarGraficas ? 'Ocultar gráficas' : 'Mostrar gráficas' }}
                </button>
            </div>

            <div v-if="mostrarGraficas" class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <!-- Registrados por punto -->
                <div class="lg:col-span-5 bg-white rounded-xl shadow border border-gray-200 p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">
                        Registrados por Punto Vive Digital
                    </h4>
                    <div class="h-64">
                        <Chart
                            v-if="comparativa.length > 0"
                            type="bar"
                            :data="registrosChartData"
                            :options="barOptions"
                            class="h-full"
                        />
                        <p v-else class="text-sm text-gray-400 text-center py-20">
                            No hay datos para graficar.
                        </p>
                    </div>
                </div>

                <!-- Ofertas y Certificados por punto -->
                <div class="lg:col-span-4 bg-white rounded-xl shadow border border-gray-200 p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">
                        Ofertas vs. Certificados por Punto
                    </h4>
                    <div class="h-64">
                        <Chart
                            v-if="comparativa.length > 0"
                            type="bar"
                            :data="ofertasChartData"
                            :options="groupedBarOptions"
                            class="h-full"
                        />
                        <p v-else class="text-sm text-gray-400 text-center py-20">
                            No hay datos para graficar.
                        </p>
                    </div>
                </div>

                <!-- Estado de los puntos -->
                <div class="lg:col-span-3 bg-white rounded-xl shadow border border-gray-200 p-5 flex flex-col">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">
                        Estado de Operación
                    </h4>
                    <div class="h-64 flex items-center justify-center">
                        <Chart
                            v-if="resumen.total_puntos > 0"
                            type="doughnut"
                            :data="estadoChartData"
                            :options="doughnutOptions"
                            class="w-full max-w-[230px]"
                        />
                        <p v-else class="text-sm text-gray-400 text-center">
                            Sin puntos registrados.
                        </p>
                    </div>
                </div>

                <!-- Leyenda compacta de códigos -->
                <div
                    v-if="comparativa.length > 0"
                    class="lg:col-span-12 bg-white rounded-xl border border-gray-200 px-4 py-3 flex flex-wrap items-center gap-2 text-xs text-gray-600"
                >
                    <span class="font-semibold text-gray-700 mr-1">Referencia de códigos:</span>
                    <span
                        v-for="item in comparativa"
                        :key="item.id"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-100 border border-gray-200"
                    >
                        <span
                            class="w-2 h-2 rounded-full shrink-0"
                            :class="
                                item.estado === 'Bloqueado'
                                    ? 'bg-red-500'
                                    : item.estado === 'Activo'
                                    ? 'bg-lime-500'
                                    : 'bg-amber-500'
                            "
                        ></span>
                        <b class="text-indigo-800">{{ item.code || `#${item.id}` }}</b>
                        <span class="text-gray-600">{{ item.nombre }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Barra de filtros y botón agregar -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4 items-center">
            <div class="md:col-span-3">
                <select
                    id="estado_punto"
                    v-model="estado"
                    @change="aplicarFiltros"
                    class="block w-full px-4 py-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="">Filtrar por estado</option>
                    <option value="Activo">Activo</option>
                    <option value="Bloqueado">Bloqueado</option>
                    <option value="Sin operador">Sin operador</option>
                </select>
            </div>

            <div class="md:col-span-6">
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg
                            class="w-4 h-4 text-gray-500"
                            aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 20 20"
                        >
                            <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"
                            />
                        </svg>
                    </div>
                    <input
                        type="search"
                        v-model="search"
                        @keydown.enter="aplicarFiltros"
                        class="block w-full p-3 ps-10 pe-36 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Buscar por nombre, código, sector u operador..."
                    />
                    <div class="absolute end-2 bottom-1.5 flex gap-1.5">
                        <button
                            type="button"
                            @click="aplicarFiltros"
                            class="text-white bg-sky-700 hover:bg-blue-800 font-medium rounded-lg text-xs px-3 py-2"
                        >
                            Buscar
                        </button>
                        <button
                            v-if="search || estado"
                            type="button"
                            @click="limpiarFiltros"
                            class="text-gray-700 bg-gray-200 hover:bg-gray-300 font-medium rounded-lg text-xs px-2.5 py-2"
                        >
                            Limpiar
                        </button>
                    </div>
                </div>
            </div>

            <div class="md:col-span-3 flex justify-end" v-if="isAdmin">
                <PrimaryLink :href="route('admin.puntos.create')" class="gap-2">
                    <PlusCircleIcon class="h-4 w-4" />
                    Agregar Punto
                </PrimaryLink>
            </div>
        </div>

        <!-- Tabla de Puntos Vive Digital -->
        <div class="flex flex-col overflow-x-auto">
            <div class="inline-block rounded-lg shadow bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full whitespace-no-wrap">
                        <thead>
                            <tr class="border-b bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                <th class="px-5 py-3">Punto Vive Digital</th>
                                <th class="px-5 py-3">Ubicación / Código</th>
                                <th class="px-5 py-3">Usuario Operador</th>
                                <th class="px-5 py-3">Estado</th>
                                <th class="px-4 py-3 text-center">Registrados</th>
                                <th class="px-4 py-3 text-center">Ofertas</th>
                                <th class="px-4 py-3 text-center">Certificados</th>
                                <th class="px-5 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="punto in puntos"
                                :key="punto.id"
                                class="border-b border-gray-200 hover:bg-gray-50 text-gray-700 transition"
                            >
                                <!-- Nombre del Punto -->
                                <td class="px-5 py-4 text-sm">
                                    <div class="font-semibold text-gray-900">
                                        {{ punto.nombre }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-0.5">
                                        ID #{{ punto.id }}
                                        <span v-if="punto.identificador_politicas">
                                            • Políticas: {{ punto.identificador_politicas }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Ubicación / Código -->
                                <td class="px-5 py-4 text-sm">
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-0.5 rounded mb-1">
                                        {{ punto.code }}
                                    </span>
                                    <div class="text-xs text-gray-700">{{ punto.direccion || 'Sin dirección' }}</div>
                                    <div class="text-xs text-gray-500">{{ punto.sector || 'Sin sector' }}</div>
                                </td>

                                <!-- Operador -->
                                <td class="px-5 py-4 text-sm">
                                    <div v-if="punto.usuario" class="flex items-center gap-3">
                                        <Avatar
                                            :label="getInitials(punto.usuario.name)"
                                            class="bg-indigo-200 text-indigo-800 font-semibold shrink-0"
                                            shape="circle"
                                        />
                                        <div>
                                            <div class="font-medium text-gray-900">{{ punto.usuario.name }}</div>
                                            <div class="text-xs text-gray-500">{{ punto.usuario.email }}</div>
                                        </div>
                                    </div>
                                    <span
                                        v-else
                                        class="inline-block bg-amber-100 text-amber-800 text-xs font-medium px-2.5 py-1 rounded"
                                    >
                                        Sin operador asignado
                                    </span>
                                </td>

                                <!-- Estado -->
                                <td class="px-5 py-4 text-sm">
                                    <div class="flex flex-col items-start gap-1.5">
                                        <span
                                            v-if="punto.usuario && punto.usuario.estado === 'Activo'"
                                            class="bg-lime-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                                        >
                                            Activo
                                        </span>
                                        <span
                                            v-else-if="punto.usuario && punto.usuario.estado === 'Bloqueado'"
                                            class="bg-red-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                                        >
                                            Bloqueado
                                        </span>
                                        <span
                                            v-else
                                            class="bg-amber-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                                        >
                                            Sin operador
                                        </span>

                                        <button
                                            v-if="isAdmin && punto.usuario"
                                            type="button"
                                            @click="confirmarCambioEstado(punto)"
                                            class="text-xs font-medium underline"
                                            :class="
                                                punto.usuario.estado === 'Activo'
                                                    ? 'text-red-600 hover:text-red-800'
                                                    : 'text-emerald-600 hover:text-emerald-800'
                                            "
                                        >
                                            {{ punto.usuario.estado === 'Activo' ? 'Bloquear punto' : 'Activar punto' }}
                                        </button>
                                    </div>
                                </td>

                                <!-- Registrados -->
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="font-bold text-gray-900">
                                        {{ formatNumber(punto.registros_count) }}
                                    </span>
                                    <div class="text-[11px] text-gray-400">
                                        {{ punto.satisfacciones_count }} encuestas
                                    </div>
                                </td>

                                <!-- Ofertas -->
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="font-bold text-gray-900">
                                        {{ formatNumber(punto.ofertas_count) }}
                                    </span>
                                    <div class="text-[11px] text-emerald-600 font-medium">
                                        {{ punto.ofertas_activas_count }} activas
                                    </div>
                                </td>

                                <!-- Certificados -->
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="font-bold text-azul">
                                        {{ formatNumber(punto.certificados_count) }}
                                    </span>
                                    <div class="text-[11px] text-gray-400">
                                        de {{ formatNumber(punto.inscritos_count) }} inscritos
                                    </div>
                                </td>

                                <!-- Acciones -->
                                <td class="px-5 py-4 text-sm">
                                    <div class="flex justify-end items-center gap-2">
                                        <Link
                                            :href="route('admin.puntos.show', punto.id)"
                                            class="inline-flex items-center gap-1 px-3 py-2 bg-azul hover:bg-sky-800 text-white text-xs font-semibold uppercase tracking-wider rounded-md shadow-sm transition"
                                        >
                                            <EyeIcon class="h-4 w-4" />
                                            Detalles
                                        </Link>
                                        <SecondaryLink
                                            v-if="isAdmin"
                                            :href="route('admin.puntos.edit', punto.id)"
                                        >
                                            Editar
                                        </SecondaryLink>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="puntos.length === 0">
                                <td colspan="8" class="px-6 py-10 text-center text-gray-500 text-sm">
                                    No se encontraron Puntos Vive Digital con los criterios seleccionados.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed, inject, ref } from "vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import PrimaryLink from "@/Components/PrimaryLink.vue";
import SecondaryLink from "@/Components/SecondaryLink.vue";
import Avatar from "primevue/avatar";
import Chart from "primevue/chart";
import {
    AcademicCapIcon,
    BuildingOffice2Icon,
    ChartBarIcon,
    CheckBadgeIcon,
    ClipboardDocumentListIcon,
    EyeIcon,
    PlusCircleIcon,
} from "@heroicons/vue/24/solid";

const swal = inject("$swal");
const page = usePage();

const props = defineProps({
    puntos: {
        type: Array,
        default: () => [],
    },
    resumen: {
        type: Object,
        default: () => ({}),
    },
    comparativa: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const breadcrumbLinks = [{ url: "", text: "Puntos Vive Digital" }];

const isAdmin = computed(() => {
    const roles = page.props.user?.roles || [];
    const perms = page.props.user?.permissions || [];
    return roles.includes("Administrador") || perms.includes("rol-listar") || perms.includes("usuarios-listar");
});

const search = ref(props.filters.search ?? "");
const estado = ref(props.filters.estado ?? "");
const mostrarGraficas = ref(true);

const aplicarFiltros = () => {
    router.get(
        route("admin.puntos.index"),
        { search: search.value, estado: estado.value },
        { preserveState: true, replace: true }
    );
};

const limpiarFiltros = () => {
    search.value = "";
    estado.value = "";
    aplicarFiltros();
};

const confirmarCambioEstado = (punto) => {
    const accion = punto.usuario.estado === "Activo" ? "bloquear" : "activar";
    const nuevoEstado = punto.usuario.estado === "Activo" ? "Bloqueado" : "Activo";
    const detalle =
        nuevoEstado === "Bloqueado"
            ? "Al bloquear el operador, este punto dejará de aparecer en los formularios de registro y satisfacción, y el operador no podrá iniciar sesión."
            : "Al activar el operador, este punto volverá a estar visible en los formularios de registro y satisfacción, y el operador podrá acceder nuevamente.";

    swal({
        title: `¿Desea ${accion} este punto?`,
        text: `${punto.nombre} (${punto.usuario.name}). ${detalle}`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: nuevoEstado === "Bloqueado" ? "#EF4444" : "#10B981",
        cancelButtonColor: "#6B7280",
        confirmButtonText: `Sí, ${accion}`,
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(
                route("admin.puntos.toggleEstado", punto.id),
                {},
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        swal({
                            title: "Estado actualizado",
                            text: `El punto ${punto.nombre} ahora está ${nuevoEstado}.`,
                            icon: "success",
                        });
                    },
                }
            );
        }
    });
};

const formatNumber = (val) => {
    return new Intl.NumberFormat("es-CO").format(val ?? 0);
};

const pointChartLabel = (punto) => {
    if (punto?.code && String(punto.code).trim() !== "") {
        return String(punto.code).trim();
    }
    const name = punto?.nombre || "";
    return name.length > 14 ? name.slice(0, 12) + "…" : name;
};

const getInitials = (name) => {
    if (!name) return "?";
    return name
        .split(" ")
        .filter(Boolean)
        .slice(0, 2)
        .map((p) => p[0].toUpperCase())
        .join("");
};

// Chart 1: Registrados por punto (etiqueta por código)
const registrosChartData = computed(() => ({
    labels: props.comparativa.map((p) => pointChartLabel(p)),
    datasets: [
        {
            label: "Registrados",
            data: props.comparativa.map((p) => p.registros),
            backgroundColor: props.comparativa.map((p) =>
                p.estado === "Bloqueado" ? "rgba(239, 68, 68, 0.75)" : "rgba(0, 72, 132, 0.85)"
            ),
            borderColor: props.comparativa.map((p) =>
                p.estado === "Bloqueado" ? "#DC2626" : "#004884"
            ),
            borderWidth: 1,
            borderRadius: 6,
        },
    ],
}));

// Chart 2: Ofertas y Certificados por punto (etiqueta por código)
const ofertasChartData = computed(() => ({
    labels: props.comparativa.map((p) => pointChartLabel(p)),
    datasets: [
        {
            label: "Ofertas",
            data: props.comparativa.map((p) => p.ofertas),
            backgroundColor: "rgba(78, 86, 211, 0.85)",
            borderRadius: 6,
        },
        {
            label: "Certificados",
            data: props.comparativa.map((p) => p.certificados),
            backgroundColor: "rgba(16, 185, 129, 0.85)",
            borderRadius: 6,
        },
    ],
}));

// Chart 3: Estado de operación
const estadoChartData = computed(() => ({
    labels: ["Activos", "Bloqueados", "Sin operador"],
    datasets: [
        {
            data: [
                props.resumen.puntos_activos ?? 0,
                props.resumen.puntos_bloqueados ?? 0,
                props.resumen.puntos_sin_usuario ?? 0,
            ],
            backgroundColor: ["#84CC16", "#EF4444", "#F59E0B"],
            hoverBackgroundColor: ["#65A30D", "#DC2626", "#D97706"],
        },
    ],
}));

const tooltipTitleCallback = (items) => {
    const idx = items?.[0]?.dataIndex;
    const p = idx !== undefined ? props.comparativa[idx] : null;
    if (!p) return items?.[0]?.label ?? "";
    const codeText = p.code ? ` (${p.code})` : "";
    return `${p.nombre}${codeText} — ${p.estado}`;
};

const barOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                title: tooltipTitleCallback,
            },
        },
    },
    scales: {
        y: { beginAtZero: true, grid: { color: "#F1F5F9" } },
        x: {
            grid: { display: false },
            ticks: {
                autoSkip: false,
                maxRotation: 35,
                minRotation: 0,
                font: { size: 11, weight: "600" },
            },
        },
    },
}));

const groupedBarOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } },
        tooltip: {
            callbacks: {
                title: tooltipTitleCallback,
            },
        },
    },
    scales: {
        y: { beginAtZero: true, grid: { color: "#F1F5F9" } },
        x: {
            grid: { display: false },
            ticks: {
                autoSkip: false,
                maxRotation: 35,
                minRotation: 0,
                font: { size: 11, weight: "600" },
            },
        },
    },
}));

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: true,
    cutout: "62%",
    plugins: {
        legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } },
    },
};
</script>
