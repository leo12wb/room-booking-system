<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({ reservation: Object });

const formatDt = (dt) => new Date(dt).toLocaleString('pt-BR', { dateStyle: 'long', timeStyle: 'short' });

const statusLabel = (s) => ({ confirmed: 'Confirmada', pending: 'Pendente', cancelled: 'Cancelada' }[s] ?? s);
const statusClass = (s) => ({
    confirmed: 'bg-green-100 text-green-700',
    pending: 'bg-yellow-100 text-yellow-700',
    cancelled: 'bg-red-100 text-red-700',
}[s] ?? '');

const destroy = () => {
    if (confirm('Deseja excluir esta reserva?')) {
        router.delete(route('reservations.destroy', props.reservation.id));
    }
};
</script>

<template>
    <Head title="Detalhes da Reserva" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Detalhes da Reserva</h2>
                <div class="flex gap-3">
                    <Link :href="route('reservations.edit', reservation.id)" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 text-sm">Editar</Link>
                    <button @click="destroy" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">Excluir</button>
                    <Link :href="route('reservations.index')" class="text-sm text-gray-600 hover:underline self-center">← Voltar</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">

                    <div class="flex justify-between items-start">
                        <h3 class="text-2xl font-bold text-gray-800">{{ reservation.room?.name }}</h3>
                        <span :class="['px-3 py-1 rounded-full text-sm font-medium', statusClass(reservation.status)]">
                            {{ statusLabel(reservation.status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                        <div>
                            <p class="text-xs text-gray-500">Usuário</p>
                            <p class="font-medium">{{ reservation.user?.name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Localização</p>
                            <p class="font-medium">{{ reservation.room?.location ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Início</p>
                            <p class="font-medium">{{ formatDt(reservation.start_datetime) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Fim</p>
                            <p class="font-medium">{{ formatDt(reservation.end_datetime) }}</p>
                        </div>
                        <div v-if="reservation.notes" class="col-span-2">
                            <p class="text-xs text-gray-500">Observações</p>
                            <p class="font-medium">{{ reservation.notes }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
