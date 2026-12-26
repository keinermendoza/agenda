<script setup lang="ts">
const props = defineProps<{
    color: string,
    texto: string
}>()
</script>

<template>
    <li class="w-fit flex items-center gap-2">
        <div class="size-4 rounded-full" :style="{ backgroundColor: color }"></div>
        <span class="h-full text-sm text-black/70">{{ texto }}</span>
    </li>
</template>
