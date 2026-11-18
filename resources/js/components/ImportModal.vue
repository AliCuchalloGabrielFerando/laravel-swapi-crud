<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

defineProps<{
    abierto: boolean;
}>();

const emit = defineEmits<{
    cerrar: [];
}>();

const form = useForm<{ swapi_id: number | null }>({
    swapi_id: null,
});

function importar() {
    form.post('/personajes/importar', {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => cerrar(),
    });
}

function cerrar() {
    form.reset();
    form.clearErrors();
    emit('cerrar');
}
</script>

<template>
    <div
        v-if="abierto"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @click.self="cerrar"
    >
        <div class="w-full max-w-sm rounded-md bg-white p-6 shadow-lg">
            <h3 class="mb-4 text-lg font-semibold">Importar desde SWAPI</h3>

            <form @submit.prevent="importar">
                <label for="swapi_id" class="mb-1 block text-sm font-medium">
                    ID del personaje (1 - 83)
                </label>
                <input
                    id="swapi_id"
                    v-model.number="form.swapi_id"
                    type="number"
                    min="1"
                    max="83"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2"
                />
                <p
                    v-if="form.errors.swapi_id"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.swapi_id }}
                </p>

                <div class="mt-6 flex justify-end gap-2">
                    <button
                        type="button"
                        :disabled="form.processing"
                        class="rounded-md border border-gray-300 px-4 py-2 hover:bg-gray-100 disabled:opacity-50"
                        @click="cerrar"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex items-center gap-2 rounded-md bg-yellow-500 px-4 py-2 font-medium text-gray-900 hover:bg-yellow-400 disabled:opacity-50"
                    >
                        <span
                            v-if="form.processing"
                            class="h-4 w-4 animate-spin rounded-full border-2 border-gray-900 border-t-transparent"
                        />
                        {{ form.processing ? 'Importando...' : 'Importar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
