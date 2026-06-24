<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ room: Object });

const form = useForm({
    name: props.room.name,
    capacity: props.room.capacity,
    location: props.room.location ?? '',
    description: props.room.description ?? '',
    status: props.room.status,
});

const submit = () => form.put(route('rooms.update', props.room.id));
</script>

<template>
    <Head title="Editar Sala" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Editar Sala</h2>
                <Link :href="route('rooms.index')" class="text-sm text-gray-600 hover:underline">← Voltar</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nome *</label>
                            <input v-model="form.name" type="text" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                            <p v-if="form.errors.name" class="text-red-600 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacidade *</label>
                            <input v-model="form.capacity" type="number" min="1" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                            <p v-if="form.errors.capacity" class="text-red-600 text-xs mt-1">{{ form.errors.capacity }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Localização</label>
                            <input v-model="form.location" type="text" class="mt-1 w-full border-gray-300 rounded-md shadow-sm" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Descrição</label>
                            <textarea v-model="form.description" rows="3" class="mt-1 w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status *</label>
                            <select v-model="form.status" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="active">Ativa</option>
                                <option value="inactive">Inativa</option>
                            </select>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                                Salvar Alterações
                            </button>
                            <Link :href="route('rooms.index')" class="px-5 py-2 rounded border text-gray-700 hover:bg-gray-50">Cancelar</Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
