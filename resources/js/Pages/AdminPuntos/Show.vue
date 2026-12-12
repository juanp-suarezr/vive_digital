<template>
    <Head :title="`Detalle - ${punto.nombre}`" />

    <AuthenticatedLayout :breadCrumbLinks="breadcrumbLinks">
        <template #header>
            Detalle del Punto Vive Digital — {{ punto.nombre }}
        </template>

        <!-- Cabecera institucional del punto -->
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden mb-6">
            <div class="relative bg-gradient-to-r from-azul via-sky-800 to-primary px-6 py-6 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded bg-white/20 backdrop-blur">
                                Código: {{ punto.code }}
                            </span>
                            <span
                                v-if="punto.identificador_politicas"
                                class="px-2.5 py-0.5 text-xs font-semibold rounded bg-white/20 backdrop-blur"
                            >
                                Políticas: {{ punto.identificador_politicas }}
                            </span>
                            <span
                                v-if="punto.usuario && punto.usuario.estado === 'Activo'"
                                class="px-2.5 py-0.5 text-xs font-bold rounded bg-lime-500 text-white"
                            >
                                Activo
                            </span>
                            <span
                                v-else-if="punto.usuario && punto.usuario.estado === 'Bloqueado'"
                                class="px-2.5 py-0.5 text-xs font-bold rounded bg-red-500 text-white"
                            >
                                Bloqueado
                            </span>
                            <span
                                v-else
                                class="px-2.5 py-0.5 text-xs font-bold rounded bg-amber-500 text-white"
                            >
                                Sin operador
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold">{{ punto.nombre }}</h1>
                        <p class="text-sm text-sky-100 mt-1 flex items-center gap-1.5">
                            <MapPinIcon class="h-4 w-4 shrink-0" />
                            {{ punto.direccion || 'Sin dirección registrada' }}
                            <span v-if="punto.sector"> — {{ punto.sector }}</span>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <SecondaryLink
                            v-if="isAdmin"
                            :href="route('admin.puntos.edit', punto.id)"
                            class="!bg-white !text-azul hover:!bg-gray-100"
                        >
                            Editar punto
                        </SecondaryLink>
                        <Link
                            :href="`/perfil?search=${punto.id}`"
                            class="inline-flex items-center px-4 py-2 bg-white/15 hover:bg-white/25 border border-white/30 rounded-md font-semibold text-xs text-white uppercase tracking-widest transition"
                        >
                            Perfil público
                        </Link>
                        <button
                            v-if="isAdmin && punto.usuario"
                            type="button"
                            @click="confirmarCambioEstado"
                            class="inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs text-white uppercase tracking-widest shadow-sm transition"
                            :class="
                                punto.usuario.estado === 'Activo'
                                    ? 'bg-red-600 hover:bg-red-700'
                                    : 'bg-emerald-600 hover:bg-emerald-700'
                            "
                        >
                            {{ punto.usuario.estado === 'Activo' ? 'Bloquear punto' : 'Activar punto' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Información general + Operador asociado -->
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-200">
                <!-- Información general del perfil -->
                <div class="lg:col-span-7 p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-2">
                        <InformationCircleIcon class="h-5 w-5 text-azul" />
                        Información General del Punto
                    </h3>
                    <p class="text-sm text-gray-700 mb-4 leading-relaxed">
                        {{ punto.perfil?.descripcion || 'Sin descripción registrada en el perfil público.' }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Correo de contacto</span>
                            <span class="font-medium text-gray-800">{{ cleanVal(punto.perfil?.email) }}</span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Teléfono / Celular</span>
                            <span class="font-medium text-gray-800">
                                {{ cleanVal(punto.perfil?.telefono) }} / {{ cleanVal(punto.perfil?.celular) }}
                            </span>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-100 sm:col-span-2">
                            <span class="text-xs text-gray-500 block">Redes sociales</span>
                            <div class="flex flex-wrap gap-3 mt-1 text-xs text-gray-700">
                                <span><b>Facebook:</b> {{ cleanVal(punto.perfil?.facebook) }}</span>
                                <span><b>Instagram:</b> {{ cleanVal(punto.perfil?.instagram) }}</span>
                                <span><b>Twitter/X:</b> {{ cleanVal(punto.perfil?.twitter) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Usuario operador vinculado -->
                <div class="lg:col-span-5 p-6 bg-gray-50/50">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-2">
                        <UserCircleIcon class="h-5 w-5 text-azul" />
                        Usuario Operador Vinculado
                    </h3>
                    <div v-if="punto.usuario" class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <Avatar
                                :label="getInitials(punto.usuario.name)"
                                class="bg-indigo-200 text-indigo-800 text-lg font-bold"
                                size="large"
                                shape="circle"
                            />
                            <div>
                                <div class="font-bold text-gray-900">{{ punto.usuario.name }}</div>
                                <div class="text-xs text-gray-500">{{ punto.usuario.email }}</div>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span
                                v-for="role in punto.usuario.roles"
                                :key="role.id"
                                class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded"
                            >
                                {{ role.name }}
                            </span>
                            <span
                                :class="punto.usuario.estado === 'Activo' ? 'bg-lime-500' : 'bg-red-500'"
                                class="text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                            >
                                {{ punto.usuario.estado }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">
                            <span v-if="punto.usuario.estado === 'Activo'">
                                Visible en los formularios de Registro y Encuesta de Satisfacción.
                            </span>
                            <span v-else class="text-red-600 font-medium">
                                Oculto en los formularios de Registro y Satisfacción por bloqueo del operador.
                            </span>
                        </p>
                        <div v-if="isAdmin" class="pt-2 border-t border-gray-100">
                            <Link
                                :href="route('users.edit', punto.usuario.id)"
                                class="text-xs font-semibold text-azul hover:underline"
                            >
                                Gestionar cuenta del operador en Usuarios →
                            </Link>
                        </div>
                    </div>
                    <div
                        v-else
                        class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800"
                    >
                        Este punto no tiene un usuario operador vinculado. Puedes asignarlo desde
                        <b>Editar punto</b>.
                    </div>
                </div>
            </div>
        </div>

        <!-- KPIs del Punto -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border-2 border-[#e1e5ea] p-5 shadow-sm">
                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <span>Registrados en el punto</span>
                    <ClipboardDocumentListIcon class="h-5 w-5 text-azul" />
                </div>
                <div class="text-3xl font-bold text-gray-800 mt-3">
                    {{ formatNumber(kpis.total_registrados) }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ formatNumber(kpis.ciudadanos_unicos) }} ciudadanos únicos • {{ formatNumber(kpis.registros_mes_actual) }} este mes
                </div>
            </div>

            <div class="bg-white rounded-xl border-2 border-[#e1e5ea] p-5 shadow-sm">
                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <span>Ofertas educativas</span>
                    <AcademicCapIcon class="h-5 w-5 text-primary" />
                </div>
                <div class="text-3xl font-bold text-gray-800 mt-3">
                    {{ formatNumber(kpis.total_ofertas) }}
                </div>
                <div class="text-xs text-emerald-600 font-medium mt-1">
                    {{ kpis.ofertas_activas }} activas actualmente
                </div>
            </div>

            <div class="bg-white rounded-xl border-2 border-[#e1e5ea] p-5 shadow-sm">
                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <span>Inscritos y Certificados</span>
                    <CheckBadgeIcon class="h-5 w-5 text-emerald-600" />
                </div>
                <div class="text-3xl font-bold text-gray-800 mt-3">
                    {{ formatNumber(kpis.certificados) }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    de {{ formatNumber(kpis.total_inscritos) }} inscritos ({{ tasaCertificacion }}% certificación)
                </div>
            </div>

            <div class="bg-white rounded-xl border-2 border-[#e1e5ea] p-5 shadow-sm">
                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <span>Satisfacción y Eventos</span>
                    <ChatBubbleLeftRightIcon class="h-5 w-5 text-amber-500" />
                </div>
                <div class="text-3xl font-bold text-gray-800 mt-3">
                    {{ formatNumber(kpis.total_satisfacciones) }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    encuestas • {{ kpis.total_eventos }} eventos publicados
                </div>
            </div>
        </div>

        <!-- Gráficas estadísticas detalladas -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
            <!-- Evolución mensual de registros -->
            <div class="lg:col-span-7 bg-white rounded-xl shadow border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3">
                    Evolución Mensual de Registros (Últimos 6 meses)
                </h3>
                <div class="h-64">
                    <Chart type="line" :data="mesesChartData" :options="lineOptions" class="h-full" />
                </div>
            </div>

            <!-- Estado de Inscripciones -->
            <div class="lg:col-span-5 bg-white rounded-xl shadow border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3">
                    Estado de Inscripciones y Certificaciones
                </h3>
                <div class="h-64 flex items-center justify-center">
                    <Chart
                        v-if="hasInscripciones"
                        type="doughnut"
                        :data="inscripcionesChartData"
                        :options="doughnutOptions"
                        class="w-full max-w-[240px]"
                    />
                    <p v-else class="text-sm text-gray-400">Sin inscripciones registradas en este punto.</p>
                </div>
            </div>

            <!-- Tipo de Servicio -->
            <div class="lg:col-span-5 bg-white rounded-xl shadow border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3">
                    Distribución por Tipo de Servicio
                </h3>
                <div class="h-64">
                    <Chart
                        v-if="charts.servicios.length > 0"
                        type="bar"
                        :data="serviciosChartData"
                        :options="horizontalBarOptions"
                        class="h-full"
                    />
                    <p v-else class="text-sm text-gray-400 text-center py-20">Sin registros de servicio.</p>
                </div>
            </div>

            <!-- Promedio de Satisfacción -->
            <div class="lg:col-span-4 bg-white rounded-xl shadow border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3">
                    Calificación Promedio de Satisfacción (1 a 4)
                </h3>
                <div class="h-64">
                    <Chart
                        v-if="kpis.total_satisfacciones > 0"
                        type="bar"
                        :data="satisfaccionChartData"
                        :options="satisfaccionOptions"
                        class="h-full"
                    />
                    <p v-else class="text-sm text-gray-400 text-center py-20">Sin encuestas de satisfacción aún.</p>
                </div>
            </div>

            <!-- Distribución por Género -->
            <div class="lg:col-span-3 bg-white rounded-xl shadow border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3">
                    Registros por Género
                </h3>
                <div class="h-64 flex items-center justify-center">
                    <Chart
                        v-if="charts.generos.length > 0"
                        type="doughnut"
                        :data="generosChartData"
                        :options="doughnutOptions"
                        class="w-full max-w-[220px]"
                    />
                    <p v-else class="text-sm text-gray-400 text-center">Sin datos demográficos.</p>
                </div>
            </div>
        </div>

        <!-- Tablas de consulta rápida -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- Ofertas recientes del punto -->
            <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-700">Ofertas Recientes del Punto</h3>
                    <Link
                        :href="`/oferts?punto=${punto.id}`"
                        class="text-xs font-semibold text-azul hover:underline"
                    >
                        Ver todas →
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-2.5 text-left">Oferta</th>
                                <th class="px-3 py-2.5 text-center">Estado</th>
                                <th class="px-3 py-2.5 text-center">Inscritos</th>
                                <th class="px-3 py-2.5 text-center">Cert.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="of in ofertas_recientes"
                                :key="of.id"
                                class="border-b border-gray-100 hover:bg-gray-50"
                            >
                                <td class="px-4 py-3">
                                    <Link
                                        :href="route('oferts.inscritos', { id: of.id })"
                                        class="font-medium text-gray-900 hover:text-azul hover:underline"
                                    >
                                        {{ of.nombre }}
                                    </Link>
                                    <div class="text-xs text-gray-400">{{ of.tipo || 'Curso' }}</div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span
                                        class="px-2 py-0.5 rounded text-xs font-semibold text-white"
                                        :class="{
                                            'bg-lime-500': of.estado === 'Activo',
                                            'bg-blue-500': of.estado === 'En formacion',
                                            'bg-gray-500': of.estado === 'Finalizado',
                                            'bg-red-500': ['Cancelado', 'Inactivo', 'Rechazado'].includes(of.estado),
                                        }"
                                    >
                                        {{ of.estado }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-center font-semibold">{{ of.total_inscritos }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-emerald-600">
                                    {{ of.certificados_count }}
                                </td>
                            </tr>
                            <tr v-if="ofertas_recientes.length === 0">
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                    Este punto aún no tiene ofertas registradas.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Últimos registros ciudadanos -->
            <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-700">Últimos Registros Ciudadanos</h3>
                    <Link
                        :href="`/registrados?punto=${punto.id}`"
                        class="text-xs font-semibold text-azul hover:underline"
                    >
                        Ver todos →
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-2.5 text-left">Ciudadano</th>
                                <th class="px-3 py-2.5 text-left">Servicio</th>
                                <th class="px-3 py-2.5 text-right">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="reg in ultimos_registros"
                                :key="reg.id"
                                class="border-b border-gray-100 hover:bg-gray-50"
                            >
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900 capitalize">
                                        {{ reg.nombres }} {{ reg.apellidos }}
                                    </div>
                                    <div class="text-xs text-gray-400">ID: {{ reg.identificacion }}</div>
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    {{ reg.tipo_servicio || 'No especificado' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-500 text-right whitespace-nowrap">
                                    {{ formatDate(reg.created_at) }}
                                </td>
                            </tr>
                            <tr v-if="ultimos_registros.length === 0">
                                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                                    Este punto aún no tiene registros ciudadanos.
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
import { computed, inject } from "vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import SecondaryLink from "@/Components/SecondaryLink.vue";
import Avatar from "primevue/avatar";
import Chart from "primevue/chart";
import {
    AcademicCapIcon,
    ChatBubbleLeftRightIcon,
    CheckBadgeIcon,
    ClipboardDocumentListIcon,
    InformationCircleIcon,
    MapPinIcon,
    UserCircleIcon,
} from "@heroicons/vue/24/solid";

const swal = inject("$swal");
const page = usePage();

const props = defineProps({
    punto: { type: Object, required: true },
    kpis: { type: Object, required: true },
    charts: { type: Object, required: true },
    ofertas_recientes: { type: Array, default: () => [] },
    ultimos_registros: { type: Array, default: () => [] },
});

const breadcrumbLinks = [
    { url: "/admin-puntos", text: "Puntos Vive Digital" },
    { url: "", text: props.punto.nombre },
];

const isAdmin = computed(() => {
    const roles = page.props.user?.roles || [];
    const perms = page.props.user?.permissions || [];
    return roles.includes("Administrador") || perms.includes("rol-listar") || perms.includes("usuarios-listar");
});

const tasaCertificacion = computed(() => {
    if (!props.kpis.total_inscritos) return 0;
    return Math.round((props.kpis.certificados / props.kpis.total_inscritos) * 100);
});

const hasInscripciones = computed(() => {
    const s = props.charts.inscripciones || {};
    return (s.certificados || 0) + (s.inscritos || 0) + (s.no_certificados || 0) + (s.en_proceso || 0) > 0;
});

const cleanVal = (val) => {
    if (!val || val === "NA" || val === "0") return "No registrado";
    return val;
};

const formatNumber = (val) => new Intl.NumberFormat("es-CO").format(val ?? 0);

const formatDate = (dateStr) => {
    if (!dateStr) return "";
    const d = new Date(dateStr);
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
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

const confirmarCambioEstado = () => {
    const accion = props.punto.usuario.estado === "Activo" ? "bloquear" : "activar";
    const nuevoEstado = props.punto.usuario.estado === "Activo" ? "Bloqueado" : "Activo";

    swal({
        title: `¿Desea ${accion} este punto?`,
        text: `El operador ${props.punto.usuario.name} cambiará a estado ${nuevoEstado}.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: nuevoEstado === "Bloqueado" ? "#EF4444" : "#10B981",
        cancelButtonColor: "#6B7280",
        confirmButtonText: `Sí, ${accion}`,
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.patch(route("admin.puntos.toggleEstado", props.punto.id), {}, { preserveScroll: true });
        }
    });
};

// Chart data
const mesesChartData = computed(() => ({
    labels: (props.charts.registros_por_mes || []).map((m) => m.label),
    datasets: [
        {
            label: "Registros",
            data: (props.charts.registros_por_mes || []).map((m) => m.total),
            fill: true,
            borderColor: "#004884",
            backgroundColor: "rgba(0, 72, 132, 0.14)",
            tension: 0.35,
            pointBackgroundColor: "#4e56d3",
            pointRadius: 4,
        },
    ],
}));

const inscripcionesChartData = computed(() => {
    const s = props.charts.inscripciones || {};
    return {
        labels: ["Certificados", "Inscritos", "No certificados", "En proceso"],
        datasets: [
            {
                data: [s.certificados || 0, s.inscritos || 0, s.no_certificados || 0, s.en_proceso || 0],
                backgroundColor: ["#10B981", "#F59E0B", "#6B7280", "#3B82F6"],
            },
        ],
    };
});

const serviciosChartData = computed(() => ({
    labels: (props.charts.servicios || []).map((s) => s.label),
    datasets: [
        {
            label: "Usos",
            data: (props.charts.servicios || []).map((s) => s.total),
            backgroundColor: ["#004884", "#4e56d3", "#0EA5E9", "#10B981", "#F59E0B", "#8B5CF6"],
            borderRadius: 6,
        },
    ],
}));

const satisfaccionChartData = computed(() => ({
    labels: (props.charts.satisfaccion || []).map((s) => s.label),
    datasets: [
        {
            label: "Promedio (1-4)",
            data: (props.charts.satisfaccion || []).map((s) => s.promedio),
            backgroundColor: "rgba(16, 185, 129, 0.85)",
            borderRadius: 6,
        },
    ],
}));

const generosChartData = computed(() => ({
    labels: (props.charts.generos || []).map((g) => g.label),
    datasets: [
        {
            data: (props.charts.generos || []).map((g) => g.total),
            backgroundColor: ["#004884", "#EC4899", "#8B5CF6", "#F59E0B"],
        },
    ],
}));

const lineOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        y: { beginAtZero: true, grid: { color: "#F1F5F9" } },
        x: { grid: { display: false } },
    },
};

const horizontalBarOptions = {
    indexAxis: "y",
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        x: { beginAtZero: true, grid: { color: "#F1F5F9" } },
        y: { grid: { display: false }, ticks: { font: { size: 11 } } },
    },
};

const satisfaccionOptions = {
    indexAxis: "y",
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        x: { beginAtZero: true, max: 4, ticks: { stepSize: 1 }, grid: { color: "#F1F5F9" } },
        y: { grid: { display: false }, ticks: { font: { size: 10 } } },
    },
};

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: true,
    cutout: "60%",
    plugins: {
        legend: { position: "bottom", labels: { boxWidth: 11, font: { size: 11 } } },
    },
};
</script>
