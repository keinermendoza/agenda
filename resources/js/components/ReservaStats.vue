<script setup lang="ts">
import {
    Card,
} from '@/components/ui/card'
import {  ReservaCalendar } from '@/types/business';
interface Props {
    ingressos?: number,
    reservas: ReservaCalendar[]
}

const props = defineProps<Props>();
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <Card class="p-4 w-fit gap-2">
            <p class="text-sm font-light italic">Ingressos do Mês</p>
            <p class="text-[hsl(335,89%,50%)] text-2xl font-bold text-right">{{props.ingressos}}</p>
        </Card>
        <Card class="text-sm p-4 w-fit gap-2">
            <p class="font-light italic">Reservas Marcadas</p>
            <p class="text-[hsl(335,89%,50%)] text-2xl font-bold text-right">{{props.reservas.length}}</p>
        </Card>
    </div>
</template>
