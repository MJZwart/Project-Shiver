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
            <BaseInput name="conditionA" title="One outcome"
                description="Describe one of two possible outcomes of this prediction."
                v-model="newPrediction.conditionA" />
            <BaseInput name="conditionB" title="Other outcome"
                description="Describe the other of two possible outcomes of this prediction."
                v-model="newPrediction.conditionB" />
            <BaseDatepicker name="deadline" title="Deadline"
                description="The date at which betting will close and a winner can be chosen."
                v-model="newPrediction.deadline" />
            <button big-button type="submit" mt-4>Submit</button>
        </form>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import BaseInput from '../../components/input/BaseInput.vue';
import BaseDatepicker from '../../components/input/BaseDatepicker.vue';
import { http } from '../../http.ts';
import type { NewPrediction } from '../types';

const emptyPrediction: NewPrediction = {
    title: '',
    description: '',
    conditionA: '',
    conditionB: '',
    deadline: '',
};

const newPrediction = ref<NewPrediction>(emptyPrediction);

const submit = async () => {
    const { data } = await http.post('/api/prediction', newPrediction.value);
    // TODO Redirect to new prediction's page, and possibly only return the ID of the new prediction for this. #36
}
</script>