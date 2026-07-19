<template>
  <div class="login-card">
    <div class="login-card-header">
      <q-img
        src="~assets/logo_flowShip.svg"
        alt="FlowShip"
        class="login-card-logo"
        width="200px"
        height="100px"
        fit="contain"
      />
      <!--<div class="login-tagline">
        <span class="tagline-primary">GESTIONA.</span>
        <span class="tagline-dark"> ENVÍA.</span>
        <span class="tagline-primary"> ENTREGA.</span>
      </div>-->
    </div>

    <div class="login-welcome">
      <h2 class="login-welcome-title">¡Bienvenido de nuevo!</h2>
      <p class="login-welcome-subtitle">
        Inicia sesión para continuar en tu cuenta
      </p>
    </div>

    <q-form @submit="onSubmit" class="login-form">
      <div class="login-field">
        <label class="login-field-label" for="login-username">Usuario</label>
        <q-input
          id="login-username"
          v-model="username"
          outlined
          hide-bottom-space
          placeholder="Ingresa tu usuario o correo electrónico"
          :rules="[(val) => !!val || 'El usuario es requerido']"
          lazy-rules
          class="login-input"
        >
          <template #prepend>
            <q-icon name="mdi-account-outline" color="grey-6" size="20px" />
          </template>
        </q-input>
      </div>

      <div class="login-field">
        <label class="login-field-label" for="login-password">Contraseña</label>
        <q-input
          id="login-password"
          v-model="password"
          outlined
          hide-bottom-space
          :type="isPwd ? 'password' : 'text'"
          placeholder="Ingresa tu contraseña"
          :rules="[(val) => !!val || 'La contraseña es requerida']"
          lazy-rules
          class="login-input"
        >
          <template #prepend>
            <q-icon name="mdi-lock-outline" color="primary" size="20px" />
          </template>
          <template #append>
            <q-icon
              :name="isPwd ? 'visibility_off' : 'visibility'"
              class="cursor-pointer text-grey-6"
              size="20px"
              @click="isPwd = !isPwd"
            />
          </template>
        </q-input>
      </div>

      <div class="row items-center justify-between login-options">
        <q-checkbox
          v-model="rememberMe"
          label="Recordarme"
          color="primary"
          dense
          class="login-checkbox"
        />
        <a href="#" class="login-forgot-link" @click.prevent
          >¿Olvidaste tu contraseña?</a
        >
      </div>

      <q-btn
        type="submit"
        unelevated
        color="primary"
        class="full-width login-submit-btn"
        :loading="loginStore.loading"
        no-caps
      >
        <span class="login-submit-label">Iniciar sesión</span>
        <q-icon name="arrow_forward" size="20px" class="login-submit-arrow" />
      </q-btn>
    </q-form>

    <div class="login-secure">
      <q-icon name="mdi-shield-check-outline" color="primary" size="18px" />
      <span>Conexión segura y encriptada</span>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";

import { useLoginStore } from "src/stores/login-store";

const loginStore = useLoginStore();
const router = useRouter();
const username = ref("");
const password = ref("");
const isPwd = ref(true);
const rememberMe = ref(false);

const onSubmit = () => {
  loginStore.login(router, username.value, password.value);
};
</script>

<style lang="scss" scoped>
.login-card {
  width: 100%;
  max-width: 420px;
  padding: 40px 36px 32px;
  border-radius: 24px;
  background: #fff;
  box-shadow:
    0 4px 6px rgba(15, 23, 42, 0.04),
    0 20px 48px rgba(15, 23, 42, 0.1);
}

.login-card-header {
  text-align: center;
  margin-bottom: 28px;
}

.login-card-logo {
  height: 80px;
  max-width: 200px;
  margin: 0 auto 10px;
}

.login-tagline {
  font-size: 0.62rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  line-height: 1.4;
}

.tagline-primary {
  color: $primary;
}

.tagline-dark {
  color: #0f172a;
}

.login-welcome {
  text-align: center;
  margin-bottom: 32px;
}

.login-welcome-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: $primary;
  margin: 0 0 8px;
  letter-spacing: -0.02em;
}

.login-welcome-subtitle {
  font-size: 0.875rem;
  color: #94a3b8;
  margin: 0;
  line-height: 1.5;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.login-field-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 8px;
}

.login-input {
  :deep(.q-field__control) {
    border-radius: 12px;
    height: 50px;
    background: #fff;
  }

  :deep(.q-field__control:before) {
    border-color: #e2e8f0;
  }

  :deep(.q-field--focused .q-field__control:before) {
    border-color: $primary;
  }

  :deep(.q-field__native) {
    font-size: 0.875rem;
    color: #334155;

    &::placeholder {
      color: #94a3b8;
    }
  }
}

.login-checkbox {
  :deep(.q-checkbox__label) {
    font-size: 0.8125rem;
    color: #64748b;
  }
}

.login-options {
  margin-top: -4px;
}

.login-forgot-link {
  font-size: 0.8125rem;
  color: $primary;
  text-decoration: none;
  font-weight: 500;
  white-space: nowrap;

  &:hover {
    text-decoration: underline;
  }
}

.login-submit-btn {
  position: relative;
  height: 52px;
  border-radius: 12px;
  font-weight: 600;
  margin-top: 4px;
  padding: 0 20px;
}

.login-submit-label {
  text-transform: uppercase;
  letter-spacing: 0.06em;
  font-size: 0.875rem;
}

.login-submit-arrow {
  position: absolute;
  right: 20px;
}

.login-secure {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  margin-top: 24px;
  font-size: 0.75rem;
  color: #94a3b8;
}
</style>
