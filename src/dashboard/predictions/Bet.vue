<template>
    <div flex flex-row gradient-primary>
        <div flex w-full justify-between items-center b-1 b-black b-solid p-2>
            <span>{{ conditionAUser?.username }}</span>
            <span>{{ conditionAUser?.betAmount ? `€${conditionAUser?.betAmount}` : 'Accept this bet' }}</span>
        </div>
        <div flex w-full justify-between items-center b-1 b-black b-solid p-2>
            <span>{{ conditionBUser?.betAmount ? `€${conditionBUser?.betAmount}` : 'Accept this bet' }}</span>
            <span>{{ conditionBUser?.username }}</span>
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