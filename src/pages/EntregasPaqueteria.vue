<template>
  <q-page padding>
    <div class="row q-mb-md items-center justify-between">
      <div>
        <div class="text-h5 text-weight-bold">
          Paquetería - Entregas del Día
        </div>
        <div class="text-caption text-grey-7">{{ formattedCurrentDate }}</div>
      </div>
      <div class="row q-gutter-sm">
        <!-- Selector de fecha -->
        <q-input
          v-model="selectedDate"
          filled
          dense
          type="date"
          label="Filtrar por fecha"
        >
          <template v-slot:append>
            <q-btn
              round
              dense
              color="primary"
              flat
              icon="search"
              @click="searchByDate"
              :loading="loading"
            />
          </template>
        </q-input>
        <q-btn label="Hoy" color="primary" @click="getTodayEntregas()"></q-btn>

        <!-- Filtro de estado -->
        <q-btn flat color="grey" icon="filter_list" class="q-ml-sm">
          <q-menu>
            <q-list style="min-width: 200px">
              <q-item clickable v-close-popup @click="filterByStatus('all')">
                <q-item-section>Todas</q-item-section>
              </q-item>
              <q-item clickable v-close-popup @click="filterByStatus('Pagado')">
                <q-item-section>En Recolección</q-item-section>
              </q-item>
              <q-item
                clickable
                v-close-popup
                @click="filterByStatus('Listo para salida')"
              >
                <q-item-section>Empacado en almacén</q-item-section>
              </q-item>
              <q-item
                clickable
                v-close-popup
                @click="filterByStatus('Entregado en bodega')"
              >
                <q-item-section>En Ruta</q-item-section>
              </q-item>
              <q-item
                clickable
                v-close-popup
                @click="filterByStatus('Entregado')"
              >
                <q-item-section>Entregado</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>
      </div>
    </div>

    <!-- Buscador -->
    <q-input
      v-model="search"
      filled
      placeholder="Buscar por número de orden o cliente"
      class="q-mb-md"
      clearable
      dense
    >
      <template v-slot:prepend>
        <q-icon name="search" />
      </template>
    </q-input>

    <!-- Vista de tarjetas de entregas -->
    <div class="row q-col-gutter-md">
      <div v-if="loading" class="col-12 flex flex-center q-pa-xl">
        <q-spinner color="primary" size="3em" />
        <div class="q-ml-sm text-subtitle1">Cargando entregas...</div>
      </div>

      <div
        v-else-if="filteredEntregas.length === 0"
        class="col-12 flex flex-center q-pa-xl text-grey-7"
      >
        <q-icon name="local_shipping" size="3em" />
        <div class="q-ml-sm text-subtitle1">No hay entregas para mostrar</div>
      </div>

      <div
        v-for="entrega in filteredEntregas"
        :key="entrega.id"
        class="col-12 col-md-6 col-lg-4"
      >
        <q-card
          :class="[
            'entrega-card',
            { 'entrega-card-priority': isPriority(entrega) },
            { 'entrega-card-completed': entrega.entregado === 1 },
          ]"
          bordered
        >
          <q-card-section class="q-pb-none">
            <div class="row items-center no-wrap">
              <div class="col">
                <div class="text-h6">#{{ entrega.orden }}</div>
                <div class="text-subtitle2">{{ entrega.nombres }}</div>
              </div>

              <div class="col-auto">
                <q-badge
                  :color="getStatusColor(entrega.estatus)"
                  text-color="white"
                  class="q-px-sm q-py-xs"
                >
                  {{ getStatusText(entrega.estatus) }}
                </q-badge>
              </div>
            </div>
          </q-card-section>

          <q-separator class="q-my-sm" />

          <q-card-section class="q-py-sm">
            <div class="row q-col-gutter-sm">
              <div class="col-6">
                <div class="text-caption text-grey-7">Fecha de entrega:</div>
                <div class="text-body2">
                  {{ formatDate(entrega.fecha_entrega) }}
                </div>
              </div>
              <div class="col-6">
                <div class="text-caption text-grey-7">Productos:</div>
                <div class="text-body2">{{ entrega.cantidad_productos }}</div>
              </div>
            </div>
          </q-card-section>

          <q-card-actions align="right">
            <q-btn
              flat
              color="primary"
              icon="visibility"
              label="Ver detalles"
              @click="viewDetails(entrega)"
            />
            <q-btn
              v-if="
                entrega.estatus === 'Entregado en bodega' &&
                entrega.entregado === 0
              "
              flat
              color="positive"
              icon="check_circle"
              label="Completar"
              @click="markAsCompleted(entrega)"
            />
          </q-card-actions>

          <q-banner
            v-if="isPriority(entrega)"
            class="bg-orange-2 text-orange-9"
          >
            <template v-slot:avatar>
              <q-icon name="priority_high" color="orange-9" />
            </template>
            Entrega prioritaria - Programada para hoy
          </q-banner>
        </q-card>
      </div>
    </div>

    <!-- Diálogo de detalles -->
    <modal-detail-order
      :modal="modal_detail"
      :selected-entrega="selectedEntrega"
      @close="closeDetail"
      @complete-entrega="openConfirmModal"
      @edit-entrega="editEntrega"
    ></modal-detail-order>

    <!-- Modal de confirmación de entrega -->
    <modal-confirm-entrega
      :modal="modal_confirm"
      :entrega="selectedEntrega"
      :loading="loadingEntrega"
      @close="closeConfirmModal"
      @entrega-confirmada="confirmarEntrega"
    ></modal-confirm-entrega>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { Notify } from "quasar";
import { api } from "src/boot/axios";
//import { useLoginStore } from "src/stores/login-store";
//import components
import modalDetailOrder from "src/components/entregas/modalDetailOrder.vue";
import modalConfirmEntrega from "src/components/entregas/modalConfirmEntrega.vue";

//const loginStore = useLoginStore();
const loading = ref(false);
const search = ref("");
const entregas = ref([]);
const selectedEntrega = ref(null);
const currentFilter = ref("all");
const modal_detail = ref(false);
const modal_confirm = ref(false);
const selectedDate = ref(new Date().toISOString().split("T")[0]);
const loadingEntrega = ref(false);

const formattedCurrentDate = computed(() => {
  const options = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  };
  return new Date().toLocaleDateString("es-ES", options);
});

const filteredEntregas = computed(() => {
  let filtered = entregas.value;

  // Filtrar por estado
  if (currentFilter.value !== "all") {
    filtered = filtered.filter((e) => e.estatus === currentFilter.value);
  }

  // Filtrar por búsqueda
  if (search.value) {
    const searchLower = search.value.toLowerCase();
    filtered = filtered.filter(
      (e) =>
        e.orden.toString().includes(searchLower) ||
        e.nombres.toLowerCase().includes(searchLower)
    );
  }

  // Ordenar por prioridad (primero las entregas de hoy)
  return filtered.sort((a, b) => {
    // Primero las que no están entregadas
    if (a.entregado !== b.entregado) {
      return a.entregado - b.entregado;
    }

    // Luego por fecha de entrega (las más cercanas primero)
    const dateA = new Date(a.fecha_entrega);
    const dateB = new Date(b.fecha_entrega);
    return dateA - dateB;
  });
});

function isPriority(entrega) {
  if (entrega.entregado === 1) return false;

  const today = new Date();
  today.setHours(0, 0, 0, 0);

  const entregaDate = new Date(entrega.fecha_entrega);
  entregaDate.setHours(0, 0, 0, 0);

  // Es prioritaria si la fecha de entrega es hoy o ya pasó
  return entregaDate <= today;
}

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

const getAllEntregas = async (fecha = null) => {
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
        message: `Mostrando entregas${
          fecha ? " para la fecha seleccionada" : ""
        }`,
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
  selectedDate.value = "";
  getAllEntregas(selectedDate.value);
};

const searchByDate = () => {
  if (!selectedDate.value) return;
  getAllEntregas(selectedDate.value);
};

function filterByStatus(status) {
  currentFilter.value = status;
}

const viewDetails = (entrega) => {
  selectedEntrega.value = Object.assign({}, entrega);
  modal_detail.value = true;
};

const closeDetail = () => {
  modal_detail.value = false;
  selectedEntrega.value = null;
};

const markAsCompleted = (entrega) => {
  selectedEntrega.value = Object.assign({}, entrega);
  modal_confirm.value = true;
};

const openConfirmModal = (entrega) => {
  selectedEntrega.value = entrega;
  modal_detail.value = false;
  modal_confirm.value = true;
};

const closeConfirmModal = () => {
  selectedEntrega.value = null;
  modal_confirm.value = false;
};

const editEntrega = (entrega) => {
  console.log("Editar entrega:", entrega);
};

const confirmarEntrega = async (nota) => {
  try {
    loadingEntrega.value = true;
    let data = { nota: nota };

    const response = await api.put(
      `entregasPedidos?id=${selectedEntrega.value.id}`,
      data
    );

    if (response.status === 200 || response.status === 201) {
      await getAllEntregas(selectedDate.value);
      Notify.create({
        color: "positive",
        message: `Entrega #${selectedEntrega.value.orden} marcada como entregada`,
        icon: "check_circle",
      });
      closeConfirmModal();
    }
  } catch (error) {
    console.error("Error al confirmar entrega:", error);
    Notify.create({
      color: "negative",
      message: `Error al confirmar entrega: ${error.message}`,
      icon: "error",
    });
  } finally {
    loadingEntrega.value = false;
  }
};

// Cargar datos al montar el componente
onMounted(() => {
  getTodayEntregas();
});
</script>

<style lang="scss" scoped>
.entrega-card {
  transition: all 0.3s ease;

  &:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
  }

  &-priority {
    border-left: 4px solid #f57c00;
  }

  &-completed {
    opacity: 0.7;
    border-left: 4px solid #4caf50;
  }
}
</style>
