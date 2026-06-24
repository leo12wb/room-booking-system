<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ room: Object });

const formatDt = (dt) => new Date(dt).toLocaleString('pt-BR');
const statusLabel = (s) => ({ confirmed: 'Confirmada', pending: 'Pendente', cancelled: 'Cancelada' }[s] ?? s);
const statusClass = (s) => ({ confirmed: 'bg-green-100 text-green-700', pending: 'bg-yellow-100 text-yellow-700', cancelled: 'bg-red-100 text-red-700' }[s] ?? '');
</script>

<template>
    <Head :title="room.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ room.name }}</h2>
                <div class="flex gap-3">
                    <Link :href="route('rooms.edit', room.id)" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 text-sm">Editar</Link>
                    <Link :href="route('rooms.index')" class="text-sm text-gray-600 hover:underline">← Voltar</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8 space-y-6">

                <div class="bg-white shadow sm:rounded-lg p-6 grid grid-cols-2 gap-4">
                    <div><p class="text-xs text-gray-500">Capacidade</p><p class="font-medium">{{ room.capacity }} pessoas</p></div>
                    <div><p class="text-xs text-gray-500">Localização</p><p class="font-medium">{{ room.location ?? '-' }}</p></div>
                    <div><p class="text-xs text-gray-500">Status</p><p class="font-medium">{{ room.status === 'active' ? 'Ativa' : 'Inativa' }}</p></div>
                    <div v-if="room.description" class="col-span-2"><p class="text-xs text-gray-500">Descrição</p><p class="font-medium">{{ room.description }}</p></div>
                </div>

                <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">Reservas desta sala</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-gray-500">Usuário</th>
                                <th class="px-6 py-3 text-left text-gray-500">Início</th>
                                <th class="px-6 py-3 text-left text-gray-500">Fim</th>
                                <th class="px-6 py-3 text-left text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="r in room.reservations" :key="r.id">
                                <td class="px-6 py-3">{{ r.user?.name }}</td>
                                <td class="px-6 py-3">{{ formatDt(r.start_datetime) }}</td>
                                <td class="px-6 py-3">{{ formatDt(r.end_datetime) }}</td>
                                <td class="px-6 py-3">
                                    <span :class="['px-2 py-1 rounded text-xs font-medium', statusClass(r.status)]">{{ statusLabel(r.status) }}</span>
                                </td>
                            </tr>
                            <tr v-if="room.reservations.length === 0">
                                <td colspan="4" class="px-6 py-6 text-center text-gray-400">Sem reservas.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
