<template>
  <q-page padding>
    <div class="row q-mb-md items-center justify-between">
      <div>
        <div class="text-h5 text-weight-bold">Entregas del Día</div>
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
              class="bg-secondary"
              flat
              icon="search"
              @click="searchByDate"
              :loading="loading"
            />
          </template>
        </q-input>
        <q-btn label="Todas" color="primary" @click="getAllEntregas()"></q-btn>

        <q-btn flat color="grey" icon="filter_list" class="q-ml-sm">
          <q-menu>
            <q-list style="min-width: 200px">
              <q-item clickable v-close-popup @click="filterByStatus('all')">
                <q-item-section>Todas</q-item-section>
              </q-item>
              <q-item
                clickable
                v-close-popup
                @click="filterByStatus('Pedido enviado almacen')"
              >
                <q-item-section>Enviado a Almacén</q-item-section>
              </q-item>
              <q-item
                clickable
                v-close-popup
                @click="filterByStatus('En ruta')"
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

    <!-- Resumen de Entregas -->
    <div class="row q-col-gutter-md q-mb-md">
      <div class="col-12 col-md-3 col-sm-3">
        <q-card class="bg-primary text-white">
          <q-card-section>
            <div class="text-h6">Total Entregas</div>
            <div class="text-h3">{{ entregas.length }}</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-md-3 col-sm-3">
        <q-card class="bg-orange-8 text-white">
          <q-card-section>
            <div class="text-h6">En Almacén</div>
            <div class="text-h3">{{ almacenCount }}</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-md-3 col-sm-3">
        <q-card class="bg-teal text-white">
          <q-card-section>
            <div class="text-h6">En Ruta</div>
            <div class="text-h3">{{ enRutaCount }}</div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12 col-md-3 col-sm-3">
        <q-card class="bg-positive text-white">
          <q-card-section>
            <div class="text-h6">Entregadas</div>
            <div class="text-h3">{{ entregadoCount }}</div>
          </q-card-section>
        </q-card>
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

    <!-- Tabla de Entregas -->
    <q-card>
      <q-table
        :rows="filteredEntregas"
        :columns="columns"
        row-key="id"
        :loading="loading"
        :pagination="pagination"
        :filter="search"
        binary-state-sort
      >
        <template v-slot:header="props">
          <q-tr :props="props">
            <q-th v-for="col in props.cols" :key="col.name" :props="props">
              {{ col.label }}
            </q-th>
            <q-th auto-width v-if="!isVendedor">Acciones</q-th>
            <q-th auto-width v-if="isVendedor">Ver Detalles</q-th>
          </q-tr>
        </template>

        <template v-slot:body="props">
          <q-tr :props="props">
            <q-td key="orden" :props="props">
              <div class="text-weight-bold">#{{ props.row.orden }}</div>
            </q-td>
            <q-td key="nombres" :props="props">{{ props.row.nombres }}</q-td>
            <q-td key="cantidad_productos" :props="props">{{
              props.row.cantidad_productos
            }}</q-td>
            <q-td key="fecha_entrega" :props="props">{{
              formatDate(props.row.fecha_entrega)
            }}</q-td>
            <q-td key="status" :props="props">
              <q-badge
                :color="getStatusColor(props.row.estatus)"
                text-color="white"
                v-if="props.row.status !== 'Entregado'"
              >
                {{ getStatusText(props.row.estatus) }}
              </q-badge>
              <q-badge color="positive" text-color="white" v-else>
                {{ props.row.status }}
              </q-badge>
            </q-td>
            <q-td auto-width v-if="!isVendedor">
              <div class="">
                <q-btn
                  size="md"
                  color="primary"
                  round
                  flat
                  icon="visibility"
                  @click="viewDetails(props.row)"
                >
                  <q-tooltip>Ver detalles</q-tooltip>
                </q-btn>
                <q-btn
                  size="md"
                  color="positive"
                  round
                  flat
                  icon="check_circle"
                  v-if="props.row.estatus === 'Entregado en bodega'"
                  @click="markAsCompleted(props.row)"
                >
                  <q-tooltip>Marcar como entregado</q-tooltip>
                </q-btn>
                <!-- Botón para entregas completadas -->
              </div>
            </q-td>
            <q-td auto-width v-if="isVendedor">
              <q-btn
                size="md"
                color="primary"
                round
                flat
                icon="visibility"
                @click="viewDetails(props.row)"
              >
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
    <modal-detail-order
      :modal="modal_detail"
      :selected-entrega="selectedEntrega"
      @close="closeDetail"
      @complete-entrega="openConfirmModal"
      @edit-entrega="editEntrega"
    ></modal-detail-order>

    <!-- Nuevo modal de confirmación de entrega -->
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
import { useLoginStore } from "src/stores/login-store";
//import components
import modalDetailOrder from "src/components/entregas/modalDetailOrder.vue";
import modalConfirmEntrega from "src/components/entregas/modalConfirmEntrega.vue";

const loginStore = useLoginStore();
const loading = ref(false);
const search = ref("");
const entregas = ref([]);
const selectedEntrega = ref(null);
const currentFilter = ref("all");
const modal_detail = ref(false);
const modal_confirm = ref(false);
const selectedDate = ref(new Date().toISOString().split("T")[0]);

// Verificar si el usuario es vendedor
const isVendedor = computed(() => {
  return loginStore.rol === "Vendedor";
});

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

const almacenCount = computed(() => {
  return entregas.value.filter(
    (e) => e.estatus === "Listo para salida" || e.estatus === "Pagado"
  ).length;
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
  if (currentFilter.value === "all") return entregas.value;
  return entregas.value.filter((e) => e.status === currentFilter.value);
});

/**
 * Función para obtener todas las entregas
 * Si se proporciona una fecha, se obtendrán las entregas de ese día
 * @param {string} fecha Fecha en formato YYYY-MM-DD
 */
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
        message: `Mostrando todas las entregas`,
        icon: "event",
      });
    }
  } catch (error) {
    console.error("Error al obtener las entregas:", error);
  } finally {
    loading.value = false;
  }
};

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

const viewDetails = (entrega) => {
  selectedEntrega.value = Object.assign({}, entrega);
  modal_detail.value = true;
};

const closeDetail = () => {
  modal_detail.value = false;
  selectedEntrega.value = null;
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
  // Aquí iría la lógica para editar la entrega
  console.log("Editar entrega:", entrega);
};

const markAsCompleted = (entrega) => {
  selectedEntrega.value = Object.assign({}, entrega);
  modal_confirm.value = true;
};

const loadingEntrega = ref(false);

const confirmarEntrega = async (nota) => {
  try {
    loadingEntrega.value = true;
    let data = { nota: nota };

    const response = await api.put(
      `entregasPedidos?id=${selectedEntrega.value.id}`,
      data
    );

    if (response.status === 200 || response.status === 201) {
      await getAllEntregas();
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

function filterByStatus(status) {
  currentFilter.value = status;
}

/**
 * Busca entregas por la fecha seleccionada
 */
const searchByDate = async () => {
  if (!selectedDate.value) return;

  // Formatear fecha para la API (YYYY-MM-DD)
  const formattedDate = selectedDate.value;

  // Llamar a la función existente con la fecha seleccionada
  await getAllEntregas(formattedDate);

  // Actualizar el título para mostrar la fecha seleccionada
  Notify.create({
    color: "info",
    message: `Mostrando entregas para: ${formatDate(formattedDate)}`,
    icon: "event",
  });
};

// Cargar datos de ejemplo
onMounted(() => {
  getAllEntregas(selectedDate.value);
});
</script>

<style lang="scss" scoped>
.q-table__card {
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}
</style>
