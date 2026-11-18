<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const flash = computed(() => page.props.flash);
</script>

<template>
    <div class="min-h-screen bg-gray-100 text-gray-900">
        <header class="bg-gray-900 text-white">
            <div class="mx-auto max-w-5xl px-4 py-4">
                <h1 class="text-xl font-semibold">Personajes Star Wars</h1>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-4 py-6">
            <div
                v-if="flash.success"
                class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800"
            >
                {{ flash.success }}
            </div>
            <div
                v-if="flash.error"
                class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800"
            >
                {{ flash.error }}
            </div>

            <slot />
        </main>
    </div>
</template>
