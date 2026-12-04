<template>
    <div flex flex-col items-center>
        <h4>Dashboard</h4>

    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { http } from '../http';

onMounted(async () => {
    const { data } = await http.get('/api/predictions');
    console.log(data);
});
</script>