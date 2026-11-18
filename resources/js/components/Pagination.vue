<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types/personaje';

const props = defineProps<{
    links: PaginationLink[];
}>();

function etiqueta(index: number, label: string): string {
    if (index === 0) {
        return 'Anterior';
    } else if (index === props.links.length - 1) {
        return 'Siguiente';
    } else {
        return label;
    }
}
</script>

<template>
    <nav
        v-if="links.length > 3"
        class="mt-4 flex flex-wrap justify-center gap-1"
    >
        <template v-for="(link, index) in links" :key="index">
            <span
                v-if="link.url === null"
                class="rounded-md px-3 py-2 text-sm text-gray-400"
            >
                {{ etiqueta(index, link.label) }}
            </span>
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                class="rounded-md px-3 py-2 text-sm"
                :class="
                    link.active
                        ? 'bg-blue-600 text-white'
                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                "
            >
                {{ etiqueta(index, link.label) }}
            </Link>
        </template>
    </nav>
</template>
