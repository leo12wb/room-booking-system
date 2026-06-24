<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    reservationsToday: Number,
    availableRooms: Number,
    reservationsMonth: Number,
    upcoming: Array,
});

const statusClass = (status) => ({
    confirmed: 'bg-green-100 text-green-700',
    pending: 'bg-yellow-100 text-yellow-700',
    cancelled: 'bg-red-100 text-red-700',
}[status] ?? 'bg-gray-100 text-gray-700');

const statusLabel = (status) => ({
    confirmed: 'Confirmada',
    pending: 'Pendente',
    cancelled: 'Cancelada',
}[status] ?? status);

const formatDate = (dt) => new Date(dt).toLocaleDateString('pt-BR');
const formatTime = (dt) => new Date(dt).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">

                <!-- Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow p-6 flex items-center gap-4">
                        <div class="text-4xl">📅</div>
                        <div>
                            <p class="text-sm text-gray-500">Reservas Hoje</p>
                            <p class="text-3xl font-bold text-blue-600">{{ reservationsToday }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center gap-4">
                        <div class="text-4xl">🏢</div>
                        <div>
                            <p class="text-sm text-gray-500">Salas Disponíveis</p>
                            <p class="text-3xl font-bold text-green-600">{{ availableRooms }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center gap-4">
                        <div class="text-4xl">📊</div>
                        <div>
                            <p class="text-sm text-gray-500">Reservas Este Mês</p>
                            <p class="text-3xl font-bold text-purple-600">{{ reservationsMonth }}</p>
                        </div>
                    </div>
                </div>

                <!-- Próximas Reservas -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">Próximas Reservas</h3>
                        <Link :href="route('reservations.index')" class="text-blue-600 text-sm hover:underline">Ver todas</Link>
                    </div>
                    <div v-if="upcoming.length === 0" class="p-6 text-gray-500 text-sm">
                        Nenhuma reserva próxima.
                    </div>
                    <ul v-else class="divide-y">
                        <li v-for="r in upcoming" :key="r.id" class="px-6 py-4 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">{{ r.room.name }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ formatDate(r.start_datetime) }} · {{ formatTime(r.start_datetime) }} - {{ formatTime(r.end_datetime) }}
                                </p>
                                <p class="text-xs text-gray-400">{{ r.user.name }}</p>
                            </div>
                            <span :class="['px-2 py-1 rounded text-xs font-medium', statusClass(r.status)]">
                                {{ statusLabel(r.status) }}
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Quick Actions -->
                <div class="flex gap-4">
                    <Link :href="route('reservations.create')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                        + Nova Reserva
                    </Link>
                    <Link :href="route('rooms.create')" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800 text-sm">
                        + Nova Sala
                    </Link>
                    <Link :href="route('calendar')" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                        Ver Calendário
                    </Link>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
