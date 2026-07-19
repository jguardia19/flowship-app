<template>
  <q-layout view="lHh Lpr lFf">
    <q-page-container class="login-page-container">
      <div class="login-split">
        <!-- Panel izquierdo -->
        <aside class="login-brand-panel gt-sm">
          <q-img
            :src="backgroundLogin"
            class="login-brand-bg"
            fit="cover"
            position="right center"
            no-spinner
            alt=""
          />

          <div class="login-brand-content">
            <q-img
              src="~assets/logo_flowShip.svg"
              alt="FlowShip"
              class="login-brand-logo"
              fit="contain"
            />

            <h1 class="login-headline">
              <span class="headline-dark">Gestiona.</span>
              <span class="headline-primary"> Envía.</span>
              <br />
              <span class="headline-dark">Entrega.</span>
            </h1>

            <p class="login-description">
              Plataforma inteligente para gestionar todo tu flujo logístico de
              principio a fin.
            </p>

            <div class="row q-col-gutter-lg login-features">
              <div
                v-for="feature in features"
                :key="feature.label"
                class="col-6 col-md-3 login-feature"
              >
                <q-icon :name="feature.icon" color="primary" size="26px" />
                <div class="login-feature-label">{{ feature.label }}</div>
                <div class="login-feature-desc">{{ feature.description }}</div>
              </div>
            </div>
          </div>
        </aside>

        <!-- Panel derecho -->
        <main class="login-form-panel">
          <div class="login-form-content">
            <router-view />
          </div>

          <footer class="login-page-footer">
            © 2026 <strong>FlowShip</strong>. Todos los derechos reservados.
          </footer>
        </main>
      </div>
    </q-page-container>
  </q-layout>
</template>

<script setup>
import backgroundLogin from "assets/background-lateral-login.png";

const features = [
  {
    icon: "mdi-package-variant-closed",
    label: "Pedidos",
    description: "Crea y administra pedidos",
  },
  {
    icon: "mdi-truck-delivery-outline",
    label: "Paqueterías",
    description: "Gestiona envíos y paqueterías",
  },
  {
    icon: "mdi-map-marker-path",
    label: "Seguimiento",
    description: "Monitorea en tiempo real",
  },
  {
    icon: "mdi-account-group-outline",
    label: "Clientes",
    description: "Administra tus clientes",
  },
];
</script>

<style lang="scss" scoped>
.login-page-container {
  background: #fff;
}

.login-split {
  display: flex;
  min-height: 100vh;
}

.login-brand-panel {
  position: relative;
  flex: 1 1 58%;
  min-height: 100vh;
  overflow: hidden;
}

.login-brand-bg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
}

.login-brand-content {
  position: relative;
  z-index: 1;
  padding: 40px 48px 48px;
  max-width: 680px;
}

.login-brand-logo {
  height: 44px;
  max-width: 190px;
  margin-bottom: 28px;
}

.login-headline {
  font-size: clamp(2.25rem, 3.2vw, 3.25rem);
  font-weight: 700;
  line-height: 1.12;
  letter-spacing: -0.03em;
  margin: 0 0 14px;
}

.headline-dark {
  color: #0f172a;
}

.headline-primary {
  color: $primary;
}

.login-description {
  font-size: 0.95rem;
  line-height: 1.65;
  color: #64748b;
  margin: 0 0 32px;
  max-width: 480px;
}

.login-features {
  max-width: 620px;
}

.login-feature-label {
  font-weight: 600;
  font-size: 0.875rem;
  color: #0f172a;
  margin-top: 8px;
}

.login-feature-desc {
  font-size: 0.75rem;
  color: #94a3b8;
  line-height: 1.35;
  margin-top: 2px;
}

.login-form-panel {
  flex: 1 1 100%;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background: #fff;
  min-width: 0;

  @media (min-width: 600px) {
    flex: 1 1 42%;
  }
}

.login-form-content {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 32px;
}

.login-page-footer {
  text-align: center;
  font-size: 0.75rem;
  color: #94a3b8;
  padding: 0 24px 28px;

  strong {
    color: #64748b;
    font-weight: 600;
  }
}
</style>
