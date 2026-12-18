<template>
    <form flex flex-col items-center @submit.prevent="submitRegister" w-md>
        <h1>Register new account</h1>

        <BaseInput v-model="credentials.username" name="username" title="Username" w-full />

        <BaseInput v-model="credentials.password" name="password" title="Password" type="password" w-full />

        <BaseInput v-model="credentials.password" name="password_confirmation" title="Repeat password" type="password"
            w-full />

        <button type="submit" big-button w-full mt-4>Register</button>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { register } from './auth';
import BaseInput from '../components/input/BaseInput.vue';

const createNewCredentials = () => {
    return {
        username: "",
        password: "",
        password_confirmation: "",
    }
}

const credentials = ref(createNewCredentials());

const submitRegister = async () => {
    register(credentials.value);
}
</script>