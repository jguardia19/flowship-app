<template>
  <q-layout view="lHh Lpr lFf">
    <q-page-container>
      <div class="row justify-center items-center" style="min-height: 100vh;">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
          <q-card class="login-card q-pa-lg">
            <q-card-section class="text-center">
              <div class="text-h5 text-primary q-mb-md">App Nova Entregas</div>
              <q-img src="~assets/logo-entregas-nova.png" style="height: 130px; max-width: 150px;" class="q-mb-lg" />
            </q-card-section>

            <router-view />

            <q-card-section class="text-center q-pt-none">
              <q-btn to="/" color="primary" label="Volver al inicio" flat class="q-mt-sm" v-if="$route.path !== '/'" />
            </q-card-section>
          </q-card>
        </div>
      </div>
    </q-page-container>
  </q-layout>
</template>

<script setup>
// No additional setup needed
</script>

<style lang="scss">
.login-card {
  border-radius: 12px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}
</style>
