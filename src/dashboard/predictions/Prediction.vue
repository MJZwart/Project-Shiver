<template>
    <div flex flex-col m-2 w-4xl items-center card @click="seeDetails" cursor-pointer>
        <h2>{{ prediction.title }}</h2>
        <span>{{ prediction.description }}</span>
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
import router from '../../router/router.ts';
import type { Prediction } from '../types';
import Bet from './Bet.vue';

const { prediction } = defineProps<{ prediction: Prediction }>();

const seeDetails = () => {
    router.push(`/prediction/${prediction.id}`)
}
</script>
