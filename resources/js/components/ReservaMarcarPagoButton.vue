<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { Check } from '@lucide/vue'
import { pagaERetirada } from '@/routes/reservas'

import { Button } from '@/components/ui/button'
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog'

const props = defineProps<{
    reservaId: number
}>()

const open = ref(false)
const processing = ref(false)

function confirmar() {
    router.patch(pagaERetirada(
        props.reservaId).url,
        {},
        {
            preserveScroll: true,
            onStart: () => (processing.value = true),
            onFinish: () => {
                processing.value = false
                open.value = false
            },
        }
    )
}

</script>

<template>
    <AlertDialog v-model:open="open">
        <AlertDialogTrigger as-child>
            <Button variant="default" type="button">
                <Check />
                Marcar como paga e retirada
            </Button>
        </AlertDialogTrigger>

        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>O cliente já retiró?</AlertDialogTitle>
                <AlertDialogDescription>
                    Utilize o batão para atualizar a reserva como retirada e 100% paga pelo cliente.
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter>
                <AlertDialogCancel :disabled="processing">
                    Cancelar
                </AlertDialogCancel>

                <Button
                    variant="default"
                    :disabled="processing"
                    @click="confirmar"
                >
                    {{ processing ? 'Atualizando...' : 'Atualizar' }}
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
