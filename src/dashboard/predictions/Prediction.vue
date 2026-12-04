<template>

</template>

<script setup lang="ts">
// TODO
interface Prediction {
    title: string,
    description: string,
    condition_a: string,
    condition_b: string,
    deadline: string,
    condition_a_winner: boolean | null,
}
const { prediction } = defineProps<{ prediction: Prediction }>();
</script>
