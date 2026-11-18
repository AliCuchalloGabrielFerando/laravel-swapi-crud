<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import PersonajeForm from '@/components/PersonajeForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Genero, Personaje, PersonajeFormData } from '@/types/personaje';

const props = defineProps<{
    personaje: Personaje;
    generos: Genero[];
}>();

const form = useForm<PersonajeFormData>({
    nombre: props.personaje.nombre,
    altura: props.personaje.altura,
    masa: props.personaje.masa,
    color_cabello: props.personaje.color_cabello ?? '',
    color_ojos: props.personaje.color_ojos ?? '',
    genero: props.personaje.genero,
    planeta_origen: props.personaje.planeta_origen ?? '',
});

function actualizar() {
    form.put(`/personajes/${props.personaje.id}`);
}
</script>

<template>
    <Head title="Editar personaje" />

    <AppLayout>
        <h2 class="mb-4 text-lg font-semibold">Editar personaje</h2>
        <PersonajeForm
            :form="form"
            :generos="generos"
            texto-boton="Actualizar"
            @submit="actualizar"
        />
    </AppLayout>
</template>
