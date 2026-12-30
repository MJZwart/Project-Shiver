<template>
    <div v-if="currentWallet">
        <h1>Wallet</h1>
        <h2>Your balance is ${{ currentWallet.balance.toFixed(2) }}</h2>
        <p>You have swiped your credit card {{ currentWallet.creditCardSwipes }} times.</p>
        <p>You have accrued a debt of ${{ currentWallet.generationalDebt.toFixed(2) }} which will increase by 0.001%
            interest daily.</p>

        <div flex flex-col>
            <h3>Top up credit</h3>
            <CreditCardIcon text-3rem hover:text-4rem cursor-pointer transition-all transition-duration-100 ease-in-out
                @click="swipe" :class="{ swipe: swiping }" />
            <span text-5rem v-if="swiping">{{ pincode }}</span>
            <h3 v-if="balanceAdded">Balance added!</h3>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { currentWallet, getWallet, topUpBalance } from './wallet';
import CreditCardIcon from '../../assets/icons/CreditCardIcon.vue';

onMounted(async () => {
    await getWallet();
});

const swiping = ref(false);
const pincode = ref("");
const balanceAdded = ref(false);
const swipe = () => {
    swiping.value = true;
    setTimeout(() => swiping.value = false, 3500);
    setTimeout(() => pincode.value = "_ _ _ _", 1300);
    setTimeout(() => pincode.value = "* _ _ _", 1800);
    setTimeout(() => pincode.value = "* * _ _", 2100);
    setTimeout(() => pincode.value = "* * * _", 2500);
    setTimeout(async () => {
        pincode.value = "* * * *"
        await topUpBalance();
    }, 3000);
    setTimeout(() => {
        pincode.value = "";
        balanceAdded.value = true;
    }, 3500);
    setTimeout(() => balanceAdded.value = false, 7000);
}
</script>

<style scoped>
.swipe {
    animation: swipe 1.5s ease-in-out both;
    transform: translate3d(0, 0, 0);
}

@keyframes swipe {
    0% {
        transform: translate3d(-2px, 0, 0)
    }

    70% {
        transform: translate3d(180px, 0, 0);
    }

    100% {
        transform: translate3d(0px, 0, 0)
    }
}
</style>