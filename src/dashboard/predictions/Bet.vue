<template>
    <div flex flex-row gradient-primary>
        <div flex w-full justify-between items-center b-1 b-black b-solid p-2>
            <span>{{ conditionAUser?.username }}</span>
            <span>{{ userBet(conditionAUser) }}</span>
        </div>
        <div flex w-full justify-between items-center b-1 b-black b-solid p-2>
            <span>{{ userBet(conditionBUser) }}</span>
            <span>{{ conditionBUser?.username }}</span>

        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { Bet, BetUser } from '../types';

const { bet } = defineProps<{ bet: Bet }>();

const conditionAUser = computed(() => {
    if (bet.betUsers[0]?.conditionA) return bet.betUsers[0];
    return bet.betUsers[1];
});
const conditionBUser = computed(() => {
    if (bet.betUsers[0]?.conditionA) return bet.betUsers[1];
    return bet.betUsers[0];
})

const userBet = (betUser: BetUser | undefined) => {
    // TODO:: Might wanna change bets a bit, if you want to consider mixed bets or betting multiple items
    if (!betUser || (betUser.betAmount || betUser.betItem) === null) return 'Accept this bet';
    if (betUser.betAmount) return `€${betUser.betAmount}`;
    if (betUser.betItem) return `${betUser.betItem.title} - (€${betUser.betItem.value})`;

}
</script>