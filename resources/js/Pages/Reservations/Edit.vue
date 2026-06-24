<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ reservation: Object, rooms: Array });

const toLocalDatetime = (dt) => {
    const d = new Date(dt);
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
};

const form = useForm({
    room_id: props.reservation.room_id,
    start_datetime: toLocalDatetime(props.reservation.start_datetime),
    end_datetime: toLocalDatetime(props.reservation.end_datetime),
    status: props.reservation.status,
    notes: props.reservation.notes ?? '',
});

const submit = () => form.put(route('reservations.update', props.reservation.id));
</script>

<template>
    <Head title="Editar Reserva" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Editar Reserva</h2>
                <Link :href="route('reservations.index')" class="text-sm text-gray-600 hover:underline">← Voltar</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sala *</label>
                            <select v-model="form.room_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option v-for="room in rooms" :key="room.id" :value="room.id">
                                    {{ room.name }} ({{ room.capacity }} pessoas)
                                </option>
                            </select>
                            <p v-if="form.errors.room_id" class="text-red-600 text-xs mt-1">{{ form.errors.room_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Data/Hora Inicial *</label>
                            <input v-model="form.start_datetime" type="datetime-local" class="mt-1 w-full border-gray-300 rounded-md shadow-sm" />
                            <p v-if="form.errors.start_datetime" class="text-red-600 text-xs mt-1">{{ form.errors.start_datetime }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Data/Hora Final *</label>
                            <input v-model="form.end_datetime" type="datetime-local" class="mt-1 w-full border-gray-300 rounded-md shadow-sm" />
                            <p v-if="form.errors.end_datetime" class="text-red-600 text-xs mt-1">{{ form.errors.end_datetime }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status *</label>
                            <select v-model="form.status" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="confirmed">Confirmada</option>
                                <option value="pending">Pendente</option>
                                <option value="cancelled">Cancelada</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Observações</label>
                            <textarea v-model="form.notes" rows="3" class="mt-1 w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                                Salvar Alterações
                            </button>
                            <Link :href="route('reservations.index')" class="px-5 py-2 rounded border text-gray-700 hover:bg-gray-50">Cancelar</Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
