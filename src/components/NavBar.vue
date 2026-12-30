<template>
    <div flex flex-row p-2.5 bg-white bg-opacity-05 w-full>
        <div flex gap-3>
            <router-link to="/">Dashboard</router-link>
            <router-link v-if="isLoggedIn" to="/predict">Predict</router-link>
        </div>

        <div ml-auto flex gap-3>
            <router-link v-if="isLoggedIn" to="/wallet">
                <Wallet text-1.6rem mb--2 /> ${{ currentBalance }}
            </router-link>
            <router-link v-if="!isLoggedIn" to="/login">Login</router-link>
            <router-link v-if="!isLoggedIn" to="/register">Register</router-link>
            <a v-if="isLoggedIn" @click="logout" cursor-pointer>Logout</a>
        </div>
    </div>
</template>

<script setup lang="ts">
import Wallet from '../assets/icons/WalletIcon.vue';
import { isLoggedIn, logout } from '../auth/auth';
import { currentBalance } from '../dashboard/wallet/wallet';
</script>