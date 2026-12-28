<template>
    <div flex flex-col m-2 w-4xl items-center v-if="prediction">
        <h1>{{ prediction.title }}</h1>
        <span font-100 text-lg m-2>{{ prediction.description }}</span>
        <span text-sm>Created by {{ prediction.username }} on {{ toLocaleString(prediction.createdAt) }}</span>
        <span text-lg>Deadline: {{ toLocaleString(prediction.deadline) }} (in {{ getTimeFromNow(prediction.deadline)
        }})</span>
        <div flex flex-row w-full gradient-primary>
            <div w-full items-center flex flex-col b-1 b-black b-solid>{{ prediction.conditionA }}
            </div>
            <div w-full items-center flex flex-col b-1 b-black b-solid>{{ prediction.conditionB }}
            </div>
        </div>
        <div w-full>
            <Bet v-for="bet in prediction.bets" :bet />
            <div v-if="prediction.bets.length === 0" flex w-full justify-center>No bets yet, go bet on it.</div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import type { Prediction } from '../types';
import Bet from './Bet.vue';
import { http } from '../../http.ts';
import { useRoute } from 'vue-router';
import { getTimeFromNow, toLocaleString } from '../../helpers/dates.ts';

const route = useRoute();

const prediction = ref<Prediction>();

onMounted(async () => {
    const predictionId = route.params.id;
    const { data } = await http.get(`/api/prediction/${predictionId}`);
    prediction.value = data.data;
});
</script>
