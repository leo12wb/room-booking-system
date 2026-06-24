<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({ rooms: Object });

const flash = computed(() => usePage().props.flash ?? {});

const destroy = (id) => {
    if (confirm('Deseja remover esta sala?')) {
        router.delete(route('rooms.destroy', id));
    }
};

const statusLabel = (s) => s === 'active' ? 'Ativa' : 'Inativa';
const statusClass = (s) => s === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600';
</script>

<template>
    <Head title="Salas" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Salas</h2>
                <Link :href="route('rooms.create')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    + Nova Sala
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

                <div v-if="flash.success" class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                    {{ flash.success }}
                </div>

                <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Nome</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Capacidade</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Localização</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left font-medium text-gray-500">Reservas</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="room in rooms.data" :key="room.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ room.name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ room.capacity }} pessoas</td>
                                <td class="px-6 py-4 text-gray-600">{{ room.location ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span :class="['px-2 py-1 rounded text-xs font-medium', statusClass(room.status)]">
                                        {{ statusLabel(room.status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ room.reservations_count }}</td>
                                <td class="px-6 py-4 flex gap-2 justify-end">
                                    <Link :href="route('rooms.show', room.id)" class="text-blue-600 hover:underline">Ver</Link>
                                    <Link :href="route('rooms.edit', room.id)" class="text-yellow-600 hover:underline">Editar</Link>
                                    <button @click="destroy(room.id)" class="text-red-600 hover:underline">Excluir</button>
                                </td>
                            </tr>
                            <tr v-if="rooms.data.length === 0">
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">Nenhuma sala cadastrada.</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="rooms.last_page > 1" class="px-6 py-4 flex gap-2">
                        <Link
                            v-for="link in rooms.links"
                            :key="link.label"
                            :href="link.url ?? '#'"
                            v-html="link.label"
                            :class="['px-3 py-1 rounded text-sm border', link.active ? 'bg-blue-600 text-white border-blue-600' : 'text-gray-700 hover:bg-gray-100']"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
