<template>
    <form @submit.prevent="submitLogin" flex flex-col items-center w-md>
        <h1>Login</h1>

        <BaseInput v-model="credentials.username" name="username" title="Username" w-full />

        <BaseInput v-model="credentials.password" name="password" title="Password" type="password" w-full />

        <button type="submit" big-button w-full mt-4>Login</button>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { login } from './auth';
import BaseInput from '../components/input/BaseInput.vue';

const credentials = ref({
    username: "",
    password: "",
});

const submitLogin = () => {
    login(credentials.value);
}
</script>