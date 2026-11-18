<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import PersonajeForm from '@/components/PersonajeForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Genero, PersonajeFormData } from '@/types/personaje';

defineProps<{
    generos: Genero[];
}>();

const form = useForm<PersonajeFormData>({
    nombre: '',
    altura: null,
    masa: null,
    color_cabello: '',
    color_ojos: '',
    genero: '',
    planeta_origen: '',
});

function guardar() {
    form.post('/personajes');
}
</script>

<template>
    <Head title="Crear personaje" />

    <AppLayout>
        <h2 class="mb-4 text-lg font-semibold">Crear personaje</h2>
        <PersonajeForm
            :form="form"
            :generos="generos"
            texto-boton="Guardar"
            @submit="guardar"
        />
    </AppLayout>
</template>
