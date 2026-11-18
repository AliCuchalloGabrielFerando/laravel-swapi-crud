<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { Genero, PersonajeFormData } from '@/types/personaje';

defineProps<{
    form: InertiaForm<PersonajeFormData>;
    generos: Genero[];
    textoBoton: string;
}>();

const emit = defineEmits<{
    submit: [];
}>();
</script>

<template>
    <form
        class="space-y-6 rounded-md bg-white p-6 shadow"
        @submit.prevent="emit('submit')"
    >
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="nombre" class="mb-1 block text-sm font-medium">
                    Nombre <span class="text-red-600">*</span>
                </label>
                <input
                    id="nombre"
                    v-model="form.nombre"
                    type="text"
                    required
                    minlength="3"
                    maxlength="100"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p v-if="form.errors.nombre" class="mt-1 text-sm text-red-600">
                    {{ form.errors.nombre }}
                </p>
            </div>

            <div>
                <label for="altura" class="mb-1 block text-sm font-medium">
                    Altura (cm)
                </label>
                <input
                    id="altura"
                    v-model.number="form.altura"
                    type="number"
                    min="1"
                    max="300"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p v-if="form.errors.altura" class="mt-1 text-sm text-red-600">
                    {{ form.errors.altura }}
                </p>
            </div>

            <div>
                <label for="masa" class="mb-1 block text-sm font-medium">
                    Masa (kg)
                </label>
                <input
                    id="masa"
                    v-model.number="form.masa"
                    type="number"
                    min="1"
                    max="500"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p v-if="form.errors.masa" class="mt-1 text-sm text-red-600">
                    {{ form.errors.masa }}
                </p>
            </div>

            <div>
                <label for="genero" class="mb-1 block text-sm font-medium">
                    Género <span class="text-red-600">*</span>
                </label>
                <select
                    id="genero"
                    v-model="form.genero"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 capitalize"
                >
                    <option value="" disabled>Selecciona un género</option>
                    <option
                        v-for="genero in generos"
                        :key="genero"
                        :value="genero"
                    >
                        {{ genero }}
                    </option>
                </select>
                <p v-if="form.errors.genero" class="mt-1 text-sm text-red-600">
                    {{ form.errors.genero }}
                </p>
            </div>

            <div>
                <label
                    for="planeta_origen"
                    class="mb-1 block text-sm font-medium"
                >
                    Planeta de origen
                </label>
                <input
                    id="planeta_origen"
                    v-model="form.planeta_origen"
                    type="text"
                    maxlength="100"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p
                    v-if="form.errors.planeta_origen"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.planeta_origen }}
                </p>
            </div>

            <div>
                <label
                    for="color_cabello"
                    class="mb-1 block text-sm font-medium"
                >
                    Color de cabello
                </label>
                <input
                    id="color_cabello"
                    v-model="form.color_cabello"
                    type="text"
                    maxlength="100"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p
                    v-if="form.errors.color_cabello"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.color_cabello }}
                </p>
            </div>

            <div>
                <label for="color_ojos" class="mb-1 block text-sm font-medium">
                    Color de ojos
                </label>
                <input
                    id="color_ojos"
                    v-model="form.color_ojos"
                    type="text"
                    maxlength="100"
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p
                    v-if="form.errors.color_ojos"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.color_ojos }}
                </p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <Link
                href="/personajes"
                class="rounded-md border border-gray-300 px-4 py-2 text-center hover:bg-gray-100"
            >
                Cancelar
            </Link>
            <button
                type="submit"
                :disabled="form.processing"
                class="flex items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
            >
                <span
                    v-if="form.processing"
                    class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"
                />
                {{ textoBoton }}
            </button>
        </div>
    </form>
</template>
