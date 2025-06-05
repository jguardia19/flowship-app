<template>
  <q-dialog v-model="modal" persistent>
    <q-card style="min-width: 350px; max-width: 600px; width: 90vw">
      <q-card-section class="row items-center q-pb-none bg-primary text-white">
        <div class="text-h6">
          Detalles de Entrega #{{ selectedEntrega?.orden }}
        </div>
        <q-space />
        <q-btn
          icon="close"
          flat
          round
          dense
          color="white"
          @click="closeModal()"
        />
      </q-card-section>

      <q-card-section v-if="selectedEntrega" class="q-pa-none q-mt-md">
        <q-tabs
          v-model="activeTab"
          dense
          class="text-grey"
          active-color="secondary"
          indicator-color="secondary"
          align="justify"
          narrow-indicator
        >
          <q-tab name="info" label="Información" icon="info" />
          <q-tab
            name="photo"
            label="Foto"
            icon="photo_camera"
            v-if="selectedEntrega.estatus === 'Entregado en bodega'"
          />
        </q-tabs>

        <q-separator />

        <q-tab-panels v-model="activeTab" animated>
          <q-tab-panel name="info" class="q-pa-md">
            <div class="row q-col-gutter-md">
              <!-- Estado de la entrega -->
              <div class="col-12">
                <q-banner class="bg-grey-2 q-mb-md">
                  <template v-slot:avatar>
                    <q-icon
                      :name="getStatusIcon(selectedEntrega.estatus)"
                      :color="getStatusColor(selectedEntrega.estatus)"
                      size="md"
                    />
                  </template>
                  <div class="text-subtitle1">
                    Estado:
                    <q-badge
                      v-if="selectedEntrega.entregado === 1"
                      color="positive"
                      text-color="white"
                      class="q-ml-sm"
                    >
                      Entregado
                    </q-badge>
                    <q-badge
                      v-else
                      :color="getStatusColor(selectedEntrega.estatus)"
                      text-color="white"
                      class="q-ml-sm"
                    >
                      {{ getStatusText(selectedEntrega.estatus) }}
                    </q-badge>
                  </div>
                </q-banner>
              </div>

              <!-- Información del cliente -->
              <div class="col-12 col-md-6">
                <q-card flat bordered class="info-card">
                  <q-card-section class="q-pb-xs">
                    <div class="text-subtitle1 text-weight-bold text-primary">
                      <q-icon name="person" size="xs" class="q-mr-xs" />
                      Información del Cliente
                    </div>
                  </q-card-section>
                  <q-card-section class="q-pt-none">
                    <q-list dense>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Cliente</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.nombres
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>ID Usuario</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.id_usuario
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Estatus de Pago</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.status
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </q-card-section>
                </q-card>
              </div>

              <!-- Detalles de la entrega -->
              <div class="col-12 col-md-6">
                <q-card flat bordered class="info-card">
                  <q-card-section class="q-pb-xs">
                    <div class="text-subtitle1 text-weight-bold text-primary">
                      <q-icon name="local_shipping" size="xs" class="q-mr-xs" />
                      Detalles de Entrega
                    </div>
                  </q-card-section>
                  <q-card-section class="q-pt-none">
                    <q-list dense>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Orden #</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.orden
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Fecha de Entrega</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            formatDate(selectedEntrega.fecha_entrega)
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Hora de Entrega</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            formatTime(selectedEntrega.fecha_entrega)
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption>Cajas</q-item-label>
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.cajas || "No especificado"
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                      <q-item>
                        <q-item-section>
                          <q-item-label caption
                            >Cantidad de Productos</q-item-label
                          >
                          <q-item-label class="text-weight-medium">{{
                            selectedEntrega.cantidad_productos
                          }}</q-item-label>
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </q-card-section>
                </q-card>
              </div>

              <!-- Fechas importantes -->
              <div class="col-12">
                <q-card flat bordered class="info-card">
                  <q-card-section class="q-pb-xs">
                    <div class="text-subtitle1 text-weight-bold text-primary">
                      <q-icon name="event" size="xs" class="q-mr-xs" />
                      Fechas Importantes
                    </div>
                  </q-card-section>
                  <q-card-section class="q-pt-none">
                    <div class="row q-col-gutter-sm">
                      <div class="col-12 col-md-6">
                        <q-list dense>
                          <q-item>
                            <q-item-section>
                              <q-item-label caption
                                >Fecha de Creación</q-item-label
                              >
                              <q-item-label class="text-weight-medium">{{
                                formatDate(selectedEntrega.fecha)
                              }}</q-item-label>
                            </q-item-section>
                          </q-item>
                          <q-item>
                            <q-item-section>
                              <q-item-label caption
                                >Fecha de Procesado</q-item-label
                              >
                              <q-item-label class="text-weight-medium">{{
                                formatDate(selectedEntrega.fecha_procesado)
                              }}</q-item-label>
                            </q-item-section>
                          </q-item>
                        </q-list>
                      </div>
                      <div class="col-12 col-md-6">
                        <q-list dense>
                          <q-item>
                            <q-item-section>
                              <q-item-label caption
                                >Fecha de Almacén</q-item-label
                              >
                              <q-item-label class="text-weight-medium">{{
                                formatDate(selectedEntrega.fecha_almacen)
                              }}</q-item-label>
                            </q-item-section>
                          </q-item>
                          <q-item>
                            <q-item-section>
                              <q-item-label caption
                                >Fecha de Salida</q-item-label
                              >
                              <q-item-label class="text-weight-medium">{{
                                formatDate(selectedEntrega.fecha_salida)
                              }}</q-item-label>
                            </q-item-section>
                          </q-item>
                        </q-list>
                      </div>
                    </div>
                  </q-card-section>
                </q-card>
              </div>

              <!-- Notas -->
              <div
                class="col-12"
                v-if="selectedEntrega.nota_orden || selectedEntrega.nota"
              >
                <q-card flat bordered class="info-card">
                  <q-card-section class="q-pb-xs">
                    <div class="text-subtitle1 text-weight-bold text-primary">
                      <q-icon name="notes" size="xs" class="q-mr-xs" />
                      Notas
                    </div>
                  </q-card-section>
                  <q-card-section class="q-pt-none">
                    <q-item v-if="selectedEntrega.nota_orden">
                      <q-item-section>
                        <q-item-label caption>Nota de Orden</q-item-label>
                        <q-item-label class="text-italic">{{
                          selectedEntrega.nota_orden
                        }}</q-item-label>
                      </q-item-section>
                    </q-item>
                    <q-item v-if="selectedEntrega.nota">
                      <q-item-section>
                        <q-item-label caption>Nota de Entrega</q-item-label>
                        <q-item-label class="text-italic">{{
                          selectedEntrega.nota
                        }}</q-item-label>
                      </q-item-section>
                    </q-item>
                  </q-card-section>
                </q-card>
              </div>
            </div>
          </q-tab-panel>

          <q-tab-panel name="photo">
            <div v-if="selectedEntrega.url_image" class="text-center">
              <q-img
                :src="selectedEntrega.url_image"
                style="max-height: 300px"
                class="rounded-borders"
              />
              <div class="text-caption q-mt-sm">Foto de entrega</div>
            </div>
            <order-photo-capture
              v-else
              :order-id="selectedEntrega.orden"
              @photo-uploaded="onPhotoUploaded"
              @photo-error="onPhotoError"
            />
          </q-tab-panel>
        </q-tab-panels>
      </q-card-section>

      <q-card-actions align="right" class="bg-grey-2">
        <q-btn flat label="Cerrar" color="primary" @click="closeModal()" />
        <q-btn
          flat
          label="Completar"
          color="positive"
          @click="markAsCompleted"
          v-if="
            selectedEntrega && selectedEntrega.estatus === 'Entregado en bodega'
          "
        />
      </q-card-actions>
    </q-card>
  </q-dialog>
</template>

<script setup>
import { ref, toRefs } from "vue";
import OrderPhotoCapture from "components/OrderPhotoCapture.vue";

const props = defineProps({
  modal: {
    type: Boolean,
    required: true,
  },
  selectedEntrega: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits([
  "update:modal",
  "edit-entrega",
  "complete-entrega",
  "photo-uploaded",
  "close",
]);
const { modal, selectedEntrega } = toRefs(props);

const activeTab = ref("info");

function getStatusColor(status) {
  switch (status) {
    case "Pagado":
      return "orange-8";
    case "Listo para salida":
      return "secondary";
    case "Entregado en bodega":
      return "teal";
    case "Entregado":
      return "positive";
    default:
      return "grey";
  }
}

function getStatusText(status) {
  switch (status) {
    case "Pagado":
      return "En Recolección";
    case "Listo para salida":
      return "Empacado en almacén";
    case "Entregado en bodega":
      return "En Ruta";
    case "Entregado":
      return "Entregado";
    default:
      return status || "Desconocido";
  }
}

function getStatusIcon(status) {
  switch (status) {
    case "Pagado":
      return "mdi-human-dolly";
    case "Listo para salida":
      return "mdi-package-variant";
    case "Entregado en bodega":
      return "mdi-truck-fast";
    case "Entregado":
      return "check_circle";
    default:
      return "help";
  }
}

function formatDate(dateString) {
  if (!dateString || dateString === "0000-00-00 00:00:00") return "No definida";

  const date = new Date(dateString);
  if (isNaN(date.getTime())) return dateString;

  return date.toLocaleDateString("es-ES", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
  });
}

function formatTime(dateString) {
  if (!dateString || dateString === "0000-00-00 00:00:00") return "No definida";

  const date = new Date(dateString);
  if (isNaN(date.getTime())) return "";

  return date.toLocaleTimeString("es-ES", {
    hour: "2-digit",
    minute: "2-digit",
  });
}

function markAsCompleted() {
  emit("complete-entrega", selectedEntrega.value);
}

function onPhotoUploaded(data) {
  emit("photo-uploaded", data);
}

function onPhotoError(error) {
  console.error("Error al subir foto:", error);
}

const closeModal = () => {
  activeTab.value = "info";
  emit("close");
};
</script>

<style lang="scss" scoped>
.info-card {
  transition: all 0.3s;

  &:hover {
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
  }
}

.q-item {
  padding: 6px 0;
}

.q-card__section + .q-card__section {
  padding-top: 0;
}
</style>
