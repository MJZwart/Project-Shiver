<template>
    <div flex flex-col gap-2>
        <h1>New prediction</h1>
        <span text-sm font-100>Describe your prediction as clear as possible. There can be only two outcomes of this
            prediction (could be a simple 'yes' or 'no').</span>
        <form @submit.prevent="submit" flex flex-col gap-3>
            <BaseInput name="title" title="Title" v-model="newPrediction.title" />
            <BaseInput name="description" title="Description"
                description="If the title isn't clear enough, describe your prediction in more detail."
                v-model="newPrediction.description" />
            <BaseInput name="condition_a" title="One outcome"
                description="Describe one of two possible outcomes of this prediction."
                v-model="newPrediction.condition_a" />
            <BaseInput name="condition_b" title="Other outcome"
                description="Describe the other of two possible outcomes of this prediction."
                v-model="newPrediction.condition_a" />
        </form>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import BaseInput from '../../components/input/BaseInput.vue';


const newPrediction = ref({
    title: '',
    description: '',
    condition_a: '',
    condition_b: '',
    deadline: '',
});

const submit = () => {

}
</script>