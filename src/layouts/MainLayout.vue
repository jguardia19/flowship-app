<template>
  <q-layout view="lHh Lpr lFf">
    <q-header elevated class="bg-white">
      <q-toolbar>
        <q-btn
          flat
          dense
          round
          icon="menu"
          aria-label="Menu"
          color="secondary"
          @click="toggleLeftDrawer"
        />

        <q-toolbar-title class="text-center">
          <span class="text-weight-bold text-secondary">App </span>
          <span class="text-weight-bold text-secondary">FlowShip</span>
        </q-toolbar-title>

        <q-btn flat round icon="notifications" color="secondary">
          <q-badge color="accent" floating />
        </q-btn>
        <q-btn flat round icon="account_circle" color="secondary">
          <q-menu>
            <q-list style="min-width: 200px">
              <q-item clickable>
                <q-item-section avatar>
                  <q-icon name="person" color="secondary" />
                </q-item-section>
                <q-item-section> {{ loginStore.user }} </q-item-section>
              </q-item>
              <q-item clickable>
                <q-item-section avatar>
                  <q-icon name="settings" />
                </q-item-section>
                <q-item-section>Configuración</q-item-section>
              </q-item>
              <q-separator />
              <q-item clickable @click="loginStore.logout(router)">
                <q-item-section avatar>
                  <q-icon name="logout" />
                </q-item-section>
                <q-item-section>Cerrar Sesión</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>
      </q-toolbar>
    </q-header>

    <q-drawer
      v-model="leftDrawerOpen"
      show-if-above
      bordered
      :width="250"
      :breakpoint="768"
      class="bg-secondary"
    >
      <q-scroll-area class="fit">
        <div class="q-pa-md q-mb-md flex flex-center">
          <img
            src="~assets/logo_flowShip_white_variant.svg"
            width="120"
            height="100"
          />
        </div>

        <q-list padding>
          <!-- Dashboard - visible para todos -->
          <EssentialLink
            :title="'Dashboard'"
            :caption="'Panel principal'"
            :icon="'dashboard'"
            :link="'/admin'"
          />

          <!-- Entregas - solo para administradores -->
          <EssentialLink
            v-if="
              loginStore.rol === 'Administrador' ||
              loginStore.rol === 'Operador'
            "
            :title="'Entregas'"
            :caption="'Gestión de entregas'"
            :icon="'local_shipping'"
            :link="'/admin/entregas'"
          />

          <!-- Paquetería - solo para administradores y paquetería -->
          <EssentialLink
            v-if="
              loginStore.rol === 'Administrador' ||
              loginStore.rol === 'Paqueteria'
            "
            :title="'Paquetería'"
            :caption="'Vista de paquetería'"
            :icon="'inventory_2'"
            :link="'/admin/entregas-paqueteria'"
          />

          <!-- Paquetería - solo para administradores y paquetería -->
          <EssentialLink
            v-if="
              loginStore.rol === 'Administrador' ||
              loginStore.rol === 'Paqueteria'
            "
            :title="'Medidas Paqueteria'"
            :caption="'Registro de medidas'"
            :icon="'inventory_2'"
            :link="'/admin/medidas-paqueteria'"
          />

          <!-- Códigos Postales Extendidos - visible para administradores y paquetería -->
          <EssentialLink
            v-if="
              loginStore.rol === 'Administrador' ||
              loginStore.rol === 'Paqueteria' ||
              loginStore.rol === 'Vendedor'
            "
            :title="'Códigos Postales'"
            :caption="'Zonas extendidas'"
            :icon="'location_on'"
            :link="'/admin/codigos-postales-extendidos'"
          />

          <!-- Mis Entregas - solo para vendedores -->
          <EssentialLink
            v-if="loginStore.rol === 'Vendedor'"
            :title="'Mis Entregas'"
            :caption="'Entregas asignadas'"
            :icon="'assignment'"
            :link="'/admin/entregas-vendedor'"
          />

          <!-- Clientes - solo para administradores -->
          <EssentialLink
            v-if="
              loginStore.rol === 'Administrador' ||
              loginStore.rol === 'Vendedor'
            "
            :title="'Clientes'"
            :caption="'Administrar clientes'"
            :icon="'people'"
            :link="'/admin/clientes'"
          />

          <!-- Configuración - solo para administradores -->
          <EssentialLink
            v-if="loginStore.rol === 'Administrador'"
            :title="'Configuración'"
            :caption="'Ajustes del sistema'"
            :icon="'settings'"
            :link="'/admin/configuracion'"
          />

          <q-separator class="q-my-md" dark />

          <q-item-label
            header
            class="text-secondary text-weight-bold q-pb-md q-px-md"
          >
            Soporte
          </q-item-label>

          <q-item clickable v-ripple class="q-ml-md">
            <q-item-section avatar>
              <q-icon name="help" color="secondary" />
            </q-item-section>
            <q-item-section>Ayuda</q-item-section>
          </q-item>

          <q-item clickable v-ripple class="q-ml-md">
            <q-item-section avatar>
              <q-icon name="contact_support" color="secondary" />
            </q-item-section>
            <q-item-section>Contacto</q-item-section>
          </q-item>
        </q-list>
      </q-scroll-area>

      <div class="absolute-bottom text-center q-pa-md">
        <div class="text-caption text-secondary">App FlowShip v1.0</div>
        <div class="text-caption text-white-7">© 2026</div>
      </div>
    </q-drawer>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref } from "vue";
import EssentialLink from "components/EssentialLink.vue";
import { useLoginStore } from "src/stores/login-store";
import { useRouter } from "vue-router";

const router = useRouter();
const loginStore = useLoginStore();

// const linksList = [
//   {
//     title: "Dashboard",
//     caption: "Panel principal",
//     icon: "dashboard",
//     link: "/admin",
//   },
//   {
//     title: "Entregas",
//     caption: "Gestión de entregas",
//     icon: "local_shipping",
//     link: "/admin/entregas",
//   },
//   {
//     title: "Paquetería",
//     caption: "Vista de paquetería",
//     icon: "inventory_2",
//     link: "/admin/entregas-paqueteria",
//   },
//   {
//     title: "Mis Entregas",
//     caption: "Entregas asignadas",
//     icon: "assignment",
//     link: "/admin/entregas-vendedor",
//   },
//   {
//     title: "Clientes",
//     caption: "Administrar clientes",
//     icon: "people",
//     link: "/admin/clientes",
//   },
//   {
//     title: "Configuración",
//     caption: "Ajustes del sistema",
//     icon: "settings",
//     link: "/admin/configuracion",
//   },
// ];

const leftDrawerOpen = ref(false);

function toggleLeftDrawer() {
  leftDrawerOpen.value = !leftDrawerOpen.value;
}
</script>

<style lang="scss" scoped>
.q-toolbar {
  height: 64px;
}

.q-drawer {
  .q-item {
    color: white;

    .q-icon {
      color: $secondary;
    }
  }
}
</style>
