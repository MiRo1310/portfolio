<script setup lang="ts">

import Backdrop from "./Backdrop.vue";
</script>

<template>
    <Teleport to="body">
        <Backdrop/>
        <div
            class="min-w-100 min-h-50 bg-gray-200 border border-gray-800 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 p-4 rounded-md">
            <slot></slot>
        </div>
    </Teleport>
</template>
