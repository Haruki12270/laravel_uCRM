<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import Label from '@Components/InputLabel.vue'
import Input from '@Components/TextInput.vue'
import { ref } from 'vue'

const model = ref('初期値が入ります')
</script>

<template>
<GuestLayout>
    <Label value="件名">タイトル</Label>
    <Input v-model="model"></Input>
    {{ model }}
</GuestLayout>
</template>