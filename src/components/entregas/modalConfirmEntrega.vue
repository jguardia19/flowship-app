<template>
  <q-dialog v-model="modal" persistent>
    <q-card style="min-width: 350px; max-width: 500px; width: 90vw">
      <q-card-section class="row items-center q-pb-none bg-positive text-white">
        <div class="text-h6">Confirmar Entrega</div>
        <q-space />
        <q-btn icon="close" flat round dense color="white" @click="emit('close')" />
      </q-card-section>

      <q-card-section class="q-pt-md">
        <div class="text-subtitle1 q-mb-md">
          ¿Confirmar la entrega del pedido #{{ entrega?.orden }}?
        </div>

        <q-input v-model="notaLocal" type="textarea" label="Nota de entrega (opcional)"
          hint="Agregue cualquier información relevante sobre la entrega" outlined class="q-mb-md" rows="4" />

      </q-card-section>

      <q-card-actions align="right" class="bg-grey-2">
        <q-btn flat label="Cancelar" color="grey" @click="emit('close')" />
        <q-btn flat label="Confirmar" color="positive" @click="confirmarEntrega()" :loading="loading" />
      </q-card-actions>
    </q-card>
  </q-dialog>
</template>

<script setup>
import { ref, toRefs } from 'vue'


const props = defineProps({
  modal: {
    type: Boolean,
    required: true
  },
  entrega: {
    type: Object,
    required: true
  },
  loading: {
    type: Boolean,
    required: true
  }
})

const emit = defineEmits(['update:modal', 'entrega-confirmada', 'close'])
const { modal, entrega } = toRefs(props)


const notaLocal = ref('')

function confirmarEntrega() {
  emit('entrega-confirmada', notaLocal.value)
  notaLocal.value = ''
}
</script>

<style lang="scss" scoped>
.q-card {
  border-radius: 8px;
}
</style>
