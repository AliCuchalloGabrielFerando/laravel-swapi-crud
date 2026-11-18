<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import ImportModal from '@/components/ImportModal.vue';
import type { Paginated, Personaje } from '@/types/personaje';
import Pagination from '@/components/Pagination.vue';

defineProps<{
    personajes: Paginated<Personaje>;
}>();

const mostrarModal = ref(false);

function eliminar(personaje: Personaje) {
    if (confirm(`¿Eliminar a ${personaje.nombre}?`)) {
        router.delete(`/personajes/${personaje.id}`, {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Personajes" />

    <AppLayout>
        <div
            class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
        >
            <h2 class="text-lg font-semibold">
                Listado ({{ personajes.total }})
            </h2>
            <div class="flex gap-2">
                <button
                    type="button"
                    class="rounded-md bg-yellow-500 px-4 py-2 font-medium text-gray-900 hover:bg-yellow-400"
                    @click="mostrarModal = true"
                >
                    Importar desde SWAPI
                </button>
                <Link
                    href="/personajes/crear"
                    class="rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700"
                >
                    Crear nuevo
                </Link>
            </div>
        </div>

        <p
            v-if="personajes.data.length === 0"
            class="rounded-md bg-white p-6 text-center text-gray-500"
        >
            No hay personajes todavía.
        </p>

        <div v-else class="overflow-x-auto rounded-md bg-white shadow">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Altura</th>
                        <th class="px-4 py-3">Masa</th>
                        <th class="px-4 py-3">Género</th>
                        <th class="px-4 py-3">Origen</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="personaje in personajes.data"
                        :key="personaje.id"
                        class="border-t"
                    >
                        <td class="px-4 py-3 font-medium">
                            {{ personaje.nombre }}
                        </td>
                        <td class="px-4 py-3">
                            {{
                                personaje.altura
                                    ? `${personaje.altura} cm`
                                    : '—'
                            }}
                        </td>
                        <td class="px-4 py-3">
                            {{ personaje.masa ? `${personaje.masa} kg` : '—' }}
                        </td>
                        <td class="px-4 py-3 capitalize">
                            {{ personaje.genero }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full px-2 py-1 text-xs font-medium"
                                :class="
                                    personaje.origen_swapi
                                        ? 'bg-yellow-100 text-yellow-800'
                                        : 'bg-gray-100 text-gray-700'
                                "
                            >
                                {{
                                    personaje.origen_swapi ? 'SWAPI' : 'Manual'
                                }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="`/personajes/${personaje.id}/editar`"
                                class="mr-3 text-blue-600 hover:underline"
                            >
                                Editar
                            </Link>
                            <button
                                type="button"
                                class="text-red-600 hover:underline"
                                @click="eliminar(personaje)"
                            >
                                Eliminar
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :links="personajes.links" />
        <ImportModal :abierto="mostrarModal" @cerrar="mostrarModal = false" />
    </AppLayout>
</template>
