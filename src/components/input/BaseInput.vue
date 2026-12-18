<template>
    <FormError :name flex flex-col>
        <label :for="name" font-bold text-lg>
            {{ title }}
        </label>
        <span v-if="description" text-sm font-100>{{ description }}</span>
        <input :id="name" v-model="model" :type p-1.75 bg-palette-grey-6 rounded-md
            :class="{ 'border-palette-yellow-4': hasError(name) }" border-palette-blue-4 c-palette-grey-2 />
    </FormError>
</template>

<script setup lang="ts">
import { hasError } from '../../http.ts';
import FormError from '../errors/FormError.vue';

const { name, title, description, type = 'text' } = defineProps<{ name: string, title: string, description?: string, type?: string }>();
const model = defineModel();
</script>