<template>
    <div v-if="currentWallet">
        <h1>Wallet</h1>
        <h2>Your balance is ${{ currentWallet.balance.toFixed(2) }}</h2>
        <p>You have swiped your credit card {{ currentWallet.creditCardSwipes }} times.</p>
        <p>You have accrued a debt of ${{ currentWallet.generationalDebt.toFixed(2) }} which will increase by 0.001%
            interest daily.</p>

        <div>
            <h3>Top up credit</h3>
            <CreditCardIcon text-3rem />
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { currentWallet, getWallet } from './wallet';
import CreditCardIcon from '../../assets/icons/CreditCardIcon.vue';

onMounted(async () => {
    await getWallet();
});
</script>