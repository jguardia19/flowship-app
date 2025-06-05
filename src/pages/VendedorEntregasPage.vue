<template>
  <q-page padding>
    <div class="row q-mb-md items-center justify-between">
      <div>
        <div class="text-h5 text-weight-bold">Mis Entregas</div>
        <div class="text-caption text-grey-7">{{ formattedCurrentDate }}</div>
      </div>
      <div class="row q-gutter-sm">
        <!-- Selector de fecha -->
        <q-input v-model="selectedDate" filled dense type="date" label="Filtrar por fecha">
          <template v-slot:append>
            <q-btn round dense color="primary" class="bg-secondary" flat icon="search" @click="searchByDate"
              :loading="loading" />
          </template>
        </q-input>
        <q-btn label="Hoy" color="primary" @click="getTodayEntregas()"></q-btn>
      </div>
    </div>

    <!-- Resumen de Entregas -->
    <div class="row q-col-gutter-md q-mb-md">
      <div class="col-12 col-md-4">
        <q-card class="bg-primary text-white">
          <q-card-section>
            <div class="text-h6">Total Entregas</div>
            <div class="text-h3">{{ entregas.length }}</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-md-4">
        <q-card class="bg-teal text-white">
          <q-card-section>
            <div class="text-h6">En Ruta</div>
            <div class="text-h3">{{ enRutaCount }}</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-md-4">
        <q-card class="bg-positive text-white">
          <q-card-section>
            <div class="text-h6">Entregadas</div>
            <div class="text-h3">{{ entregadoCount }}</div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <!-- Buscador -->
    <q-input v-model="search" filled placeholder="Buscar por número de orden o cliente" class="q-mb-md" clearable dense>
      <template v-slot:prepend>
        <q-icon name="search" />
      </template>
    </q-input>

    <!-- Tabla de Entregas -->
    <q-card>
      <q-table :rows="filteredEntregas" :columns="columns" row-key="id" :loading="loading" :pagination="pagination"
        :filter="search" binary-state-sort>
        <template v-slot:header="props">
          <q-tr :props="props">
            <q-th v-for="col in props.cols" :key="col.name" :props="props">
              {{ col.label }}
            </q-th>
            <q-th auto-width>Ver Detalles</q-th>
          </q-tr>
        </template>

        <template v-slot:body="props">
          <q-tr :props="props">
            <q-td key="orden" :props="props">
              <div class="text-weight-bold">#{{ props.row.orden }}</div>
            </q-td>
            <q-td key="nombres" :props="props">{{ props.row.nombres }}</q-td>
            <q-td key="cantidad_productos" :props="props">{{ props.row.cantidad_productos }}</q-td>
            <q-td key="fecha_entrega" :props="props">{{ formatDate(props.row.fecha_entrega) }}</q-td>
            <q-td key="status" :props="props">
              <q-badge :color="getStatusColor(props.row.estatus)" text-color="white">
                {{ getStatusText(props.row.estatus) }}
              </q-badge>
            </q-td>
            <q-td auto-width>
              <q-btn size="md" color="primary" round flat icon="visibility" @click="viewDetails(props.row)">
                <q-tooltip>Ver detalles</q-tooltip>
              </q-btn>
            </q-td>
          </q-tr>
        </template>

        <template v-slot:no-data>
          <div class="full-width row flex-center q-pa-md text-grey-8">
            <q-icon name="local_shipping" size="2em" class="q-mr-sm" />
            No hay entregas programadas para hoy
          </div>
        </template>
      </q-table>
    </q-card>

    <!-- Diálogo de detalles -->
    <q-dialog v-model="modal_detail" persistent>
      <q-card style="min-width: 350px; max-width: 600px; width: 90vw">
        <q-card-section class="row items-center q-pb-none bg-primary text-white">
          <div class="text-h6">
            Detalles de Entrega #{{ selectedEntrega?.orden }}
          </div>
          <q-space />
          <q-btn icon="close" flat round dense color="white" @click="closeDetail()" />
        </q-card-section>

        <q-card-section v-if="selectedEntrega" class="q-pa-none q-mt-md">
          <q-tabs v-model="activeTab" dense class="text-grey" active-color="secondary" indicator-color="secondary"
            align="justify" narrow-indicator>
            <q-tab name="info" label="Información" icon="info" />
            <q-tab name="gallery" label="Galería" icon="photo_library" />
          </q-tabs>

          <q-separator />

          <q-tab-panels v-model="activeTab" animated>
            <q-tab-panel name="info">
              <div class="row q-col-gutter-md">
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
                            <q-item-label class="text-weight-medium">{{ selectedEntrega.nombres }}</q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Teléfono</q-item-label>
                            <q-item-label class="text-weight-medium">{{ selectedEntrega.telefono || 'No disponible'
                              }}</q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Dirección</q-item-label>
                            <q-item-label class="text-weight-medium">{{ selectedEntrega.direccion || 'No disponible'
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
                            <q-item-label class="text-weight-medium">{{ selectedEntrega.orden }}</q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Fecha de Entrega</q-item-label>
                            <q-item-label class="text-weight-medium">{{ formatDate(selectedEntrega.fecha_entrega)
                              }}</q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Estado</q-item-label>
                            <q-item-label class="text-weight-medium">
                              <q-badge :color="getStatusColor(selectedEntrega.estatus)" text-color="white">
                                {{ getStatusText(selectedEntrega.estatus) }}
                              </q-badge>
                            </q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Productos</q-item-label>
                            <q-item-label class="text-weight-medium">{{ selectedEntrega.cantidad_productos
                              }}</q-item-label>
                          </q-item-section>
                        </q-item>
                      </q-list>
                    </q-card-section>
                  </q-card>
                </div>
              </div>
            </q-tab-panel>

            <q-tab-panel name="gallery">
              <order-gallery :order-id="selectedEntrega.id" />
            </q-tab-panel>
          </q-tab-panels>
        </q-card-section>

        <q-card-actions align="right" class="bg-grey-2">
          <q-btn flat label="Cerrar" color="primary" @click="closeDetail()" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { Notify } from "quasar";
import { api } from "src/boot/axios";
//import { useLoginStore } from "src/stores/login-store";
import OrderGallery from "src/components/OrderGallery.vue";

//const loginStore = useLoginStore();
const loading = ref(false);
const search = ref("");
const entregas = ref([]);
const selectedEntrega = ref(null);
const modal_detail = ref(false);
const activeTab = ref("info");
const selectedDate = ref(new Date().toISOString().split("T")[0]);

const pagination = ref({
  rowsPerPage: 10,
});

const columns = [
  {
    name: "orden",
    label: "Orden",
    field: "orden",
    sortable: true,
    align: "left",
  },
  {
    name: "nombres",
    label: "Cliente",
    field: "nombres",
    sortable: true,
    align: "left",
  },
  {
    name: "cantidad_productos",
    label: "Cantidad",
    field: "cantidad_productos",
    sortable: true,
    align: "center",
  },
  {
    name: "fecha_entrega",
    label: "Fecha Entrega",
    field: "fecha_entrega",
    sortable: true,
    align: "center",
  },
  {
    name: "status",
    label: "Estado",
    field: "status",
    sortable: true,
    align: "center",
  },
];

const formattedCurrentDate = computed(() => {
  const options = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  };
  return new Date().toLocaleDateString("es-ES", options);
});

const enRutaCount = computed(() => {
  return entregas.value.filter(
    (e) => e.estatus === "Entregado en bodega" && e.entregado === 0
  ).length;
});

const entregadoCount = computed(() => {
  return entregas.value.filter((e) => e.entregado === 1).length;
});

const filteredEntregas = computed(() => {
  return entregas.value;
});

/**
 * Función para obtener todas las entregas del vendedor
 * Si se proporciona una fecha, se obtendrán las entregas de ese día
 * @param {string} fecha Fecha en formato YYYY-MM-DD
 */
const getVendedorEntregas = async (fecha = null) => {
  loading.value = true;
  try {
    let url = "entregasPedidos";
    if (fecha) {
      url += `?fecha=${fecha}`;
    }
    const response = await api.get(`${url}`);
    if (response.status === 200 || response.status === 201) {
      entregas.value = response.data;
      Notify.create({
        color: "info",
        message: `Mostrando entregas${fecha ? " para la fecha seleccionada" : ""}`,
        icon: "event",
      });
    }
  } catch (error) {
    console.error("Error al obtener las entregas:", error);
    Notify.create({
      color: "negative",
      message: "Error al cargar las entregas",
      icon: "error",
    });
  } finally {
    loading.value = false;
  }
};

const getTodayEntregas = () => {
  selectedDate.value = new Date().toISOString().split("T")[0];
  getVendedorEntregas(selectedDate.value);
};

const searchByDate = () => {
  if (!selectedDate.value) return;
  getVendedorEntregas(selectedDate.value);
};

function formatDate(dateString) {
  if (!dateString || dateString === "0000-00-00 00:00:00") return "No definida";

  const date = new Date(dateString);
  if (isNaN(date.getTime())) return dateString;

  return date.toLocaleString("es-ES", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

function getStatusColor(status) {
  switch (status) {
    case "Pagado":
      return "orange-8";
    case "Listo para salida":
      return "orange-8";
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
      return "En Almacén";
    case "Listo para salida":
      return "En Almacén";
    case "Entregado en bodega":
      return "En Ruta";
    case "Entregado":
      return "Entregado";
    default:
      return status;
  }
}

const viewDetails = (entrega) => {
  selectedEntrega.value = Object.assign({}, entrega);
  modal_detail.value = true;
};

const closeDetail = () => {
  modal_detail.value = false;
  selectedEntrega.value = null;
  activeTab.value = "info";
};

// Cargar datos al montar el componente
onMounted(() => {
  getVendedorEntregas()
});
</script>

<style lang="scss" scoped>
.q-table__card {
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.info-card {
  height: 100%;
  border-radius: 8px;
}

.q-card__section+.q-card__section {
  padding-top: 0;
}
</style>
