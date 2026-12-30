import { computed, ref } from "vue";
import { getUser, updateUserBalance } from "../../auth/auth";
import { http } from "../../http";
import type { Wallet } from "./types";

export const currentBalance = computed(() => (getUser.value?.balance ?? 0).toFixed(2));

const wallet = ref<Wallet>();

export const currentWallet = computed(() => wallet.value);

export const getWallet = async() => {
    const {data} = await http.get('/api/wallet');
    wallet.value = data.data;
}

export const topUpBalance = async() => {
    const {data} = await http.post('/api/wallet');
    wallet.value = data.data;
    updateUserBalance(data.data.balance);
}