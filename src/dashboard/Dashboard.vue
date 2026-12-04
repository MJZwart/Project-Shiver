<template>
    <div flex flex-col items-center>
        <h4>Dashboard</h4>
        <PredictionEl v-for="prediction in predictions" :prediction />
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { http } from '../http';
import type { Prediction } from './types';
import PredictionEl from './predictions/Prediction.vue';

const predictions = ref<Prediction[]>();

onMounted(async () => {
    const { data } = await http.get('/api/predictions');
    predictions.value = data.data;
});
</script>