<template>
    <div>
        <slot />
        <div v-for="message in getError(name)" c-palette-yellow-4>{{ message }}</div>
    </div>
</template>

<script setup lang="ts">
import { getError } from '../../http';

const { name } = defineProps<{
    name: string
}>()
</script>
