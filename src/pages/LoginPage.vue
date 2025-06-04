<template>
  <q-card-section>
    <div class="text-center q-mb-lg">
      <div class="text-h5 text-weight-bold">Iniciar Sesión</div>
      <div class="text-caption text-grey-7">Ingrese sus credenciales para continuar</div>
    </div>

    <q-form @submit="onSubmit" class="q-gutter-md">
      <q-input filled v-model="username" label="Usuario" type="text" :rules="[val => !!val || 'El usuarioes requerido']"
        lazy-rules>
        <template v-slot:prepend>
          <q-icon name="mdi-account" color="primary" />
        </template>
      </q-input>

      <q-input filled v-model="password" label="Contraseña" :type="isPwd ? 'password' : 'text'"
        :rules="[val => !!val || 'La contraseña es requerida']" lazy-rules>
        <template v-slot:prepend>
          <q-icon name="lock" color="primary" />
        </template>
        <template v-slot:append>
          <q-icon :name="isPwd ? 'visibility_off' : 'visibility'" class="cursor-pointer" @click="isPwd = !isPwd" />
        </template>
      </q-input>

      <div class="q-mt-lg">
        <q-btn label="Iniciar sesión" type="submit" color="primary" class="full-width" size="lg"
          :loading="loginStore.loading" />
      </div>

    </q-form>
  </q-card-section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

import { useLoginStore } from 'src/stores/login-store'

const loginStore = useLoginStore()
const router = useRouter()
const username = ref('')
const password = ref('')
const isPwd = ref(true)


// Probar notificación al montar el componente
onMounted(() => {

})



const onSubmit = () => {

  loginStore.login(router, username.value, password.value)

}
</script>

<style scoped>
/* Add any additional styling here */
</style>
