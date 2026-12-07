<template>
    <div flex flex-row>
        <div flex flex-col w-full items-center b-1 b-black b-solid>
            <span>{{ conditionAUser?.username }}</span>
            <span>{{ conditionAUser?.betAmount ? `€${conditionAUser?.betAmount}` : 'Accept this bet' }}</span>
        </div>
        <div flex flex-col w-full items-center b-1 b-black b-solid>
            <span>{{ conditionBUser?.username }}</span>
            <span>{{ conditionBUser?.betAmount ? `€${conditionBUser?.betAmount}` : 'Accept this bet' }}</span>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { Bet } from '../types';

const { bet } = defineProps<{ bet: Bet }>();

const conditionAUser = computed(() => {
    if (bet.betUsers[0]?.conditionA) return bet.betUsers[0];
    return bet.betUsers[1];
});
const conditionBUser = computed(() => {
    if (bet.betUsers[0]?.conditionA) return bet.betUsers[1];
    return bet.betUsers[0];
})
</script>