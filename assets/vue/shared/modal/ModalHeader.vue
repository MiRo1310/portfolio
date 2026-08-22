<script setup lang="ts">
import {X} from '@lucide/vue'

defineProps<{ title: string, goBack?: boolean }>();
const emits = defineEmits(["goBack", "close"]);
</script>

<template>
    <div class="flex items-center gap-2">
        <span v-if="goBack" @click="emits('goBack')"></span>
        <p class="truncate flex-1">{{ title }}</p>
        <div>
            <X class="text-gray-600 hover:text-black cursor-pointer" @click="emits('close')"/>
        </div>

    </div>
</template>

<style scoped>

</style>
