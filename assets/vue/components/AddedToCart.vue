<script setup lang="ts">
import {ModalState} from "../composables/modalState";
import Modal from "../shared/modal/Modal.vue";
import ModalHeader from "../shared/modal/ModalHeader.vue";
import ModalBody from "../shared/modal/ModalBody.vue";
import ModalFooter from "../shared/modal/ModalFooter.vue";

const props = defineProps<{ originHtml: string, productId: string }>();

const modalState = new ModalState();

const buttonClick = async () => {
    const result = await fetch('/shop/cart/add_to_cart', {
        method: 'POST',
        body: new URLSearchParams({id: props.productId, quantity: "1"}),
    })
    modalState.setStatus(result.ok)
    modalState.toggle()
}
</script>

<template>

    <Modal :modalState :origin-html @click="buttonClick">
        <ModalHeader title="Artikel hinzugefügt" @goBack="" :modalState/>
        <ModalBody>
            <p v-if="modalState.status">Produkt wurde erfolgreich hinzugefügt</p>
            <p v-else>Produkt konnte nicht hinzugefügt werden</p>
        </ModalBody>
        <ModalFooter>
            <button class="btn btn--neutral">Weiter einkaufen</button>
            <button class="btn btn--blue">Zum Warenkorb</button>
        </ModalFooter>
    </Modal>
</template>

<style scoped>

</style>
