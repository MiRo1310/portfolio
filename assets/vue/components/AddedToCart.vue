<script setup lang="ts">
import {ref} from "vue";
import Modal from "../shared/modal/Modal.vue";
import ModalHeader from "../shared/modal/ModalHeader.vue";

const props = defineProps<{ originHtml: string, productId: string }>();

const open = ref(false);

const buttonClick = async () => {
    const result = await fetch('/shop/cart/add_to_cart', {
        method: 'POST',
        body: new URLSearchParams({id: props.productId, quantity: "1"}),
    })
    console.log(result);
    open.value = true;
}
</script>

<template>
    <div v-html="originHtml" @click="buttonClick"/>
    <Modal v-if="open">
        <ModalHeader title="Artikel hinzugefügt" @goBack="open = false" @close="open = false"/>
        ProduktId :{{ productId }}
    </Modal>
</template>

<style scoped>

</style>
