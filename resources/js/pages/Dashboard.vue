<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';
import Calendar from '@/components/Calendar.vue';
import ReservaStats from '@/components/ReservaStats.vue'

import { ReservaCalendar } from '@/types/business';
defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Menu',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    reservas: ReservaCalendar[],
    mesTexto?: string,
    ingressos?: number
}>()

</script>

<template>
    <Head title="Menu" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <ReservaStats :ingressos="props.ingressos" :reservas="props.reservas" />
        <div>
            <Calendar v-bind="props" />
        </div>

    </div>
</template>
