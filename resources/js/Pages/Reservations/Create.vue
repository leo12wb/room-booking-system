<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({ rooms: Array });

const form = useForm({
    room_id: '',
    start_datetime: '',
    end_datetime: '',
    notes: '',
});

const submit = () => form.post(route('reservations.store'));
</script>

<template>
    <Head title="Nova Reserva" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Nova Reserva</h2>
                <Link :href="route('reservations.index')" class="text-sm text-gray-600 hover:underline">← Voltar</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sala *</label>
                            <select v-model="form.room_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Selecione uma sala</option>
                                <option v-for="room in rooms" :key="room.id" :value="room.id">
                                    {{ room.name }} ({{ room.capacity }} pessoas)
                                </option>
                            </select>
                            <p v-if="form.errors.room_id" class="text-red-600 text-xs mt-1">{{ form.errors.room_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Data/Hora Inicial *</label>
                            <input v-model="form.start_datetime" type="datetime-local" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                            <p v-if="form.errors.start_datetime" class="text-red-600 text-xs mt-1">{{ form.errors.start_datetime }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Data/Hora Final *</label>
                            <input v-model="form.end_datetime" type="datetime-local" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                            <p v-if="form.errors.end_datetime" class="text-red-600 text-xs mt-1">{{ form.errors.end_datetime }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Observações</label>
                            <textarea v-model="form.notes" rows="3" class="mt-1 w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>

                        <div v-if="form.errors.room_id && form.errors.room_id.includes('reservada')" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded text-sm">
                            {{ form.errors.room_id }}
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                                Reservar
                            </button>
                            <Link :href="route('reservations.index')" class="px-5 py-2 rounded border text-gray-700 hover:bg-gray-50">Cancelar</Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
