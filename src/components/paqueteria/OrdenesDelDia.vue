<template>
  <div>
    <q-card>
      <q-card-section>
        <div class="row items-center justify-between q-mb-md">
          <div class="text-subtitle1 text-weight-bold">Órdenes del Día con Paquetería</div>
          <div class="row q-gutter-sm">
            <q-input v-model="selectedDate" filled dense type="date" label="Filtrar por fecha">
              <template v-slot:append>
                <q-btn round dense flat icon="search" color="primary" @click="cargarOrdenesPorFecha"
                  :loading="loadingOrdenes" />
              </template>
            </q-input>
            <q-btn label="Hoy" color="primary" @click="cargarOrdenesHoy" :loading="loadingOrdenes" />
          </div>
        </div>

        <q-input v-model="searchOrden" filled dense placeholder="Buscar por número de orden o cliente" class="q-mb-md">
          <template v-slot:prepend>
            <q-icon name="search" />
          </template>
        </q-input>

        <q-table :rows="cajasPorOrden" :columns="columns" row-key="cajaId" :loading="loadingOrdenes"
          :filter="searchOrden" :pagination="pagination" binary-state-sort>
          <template v-slot:header="props">
            <q-tr :props="props">
              <q-th v-for="col in props.cols" :key="col.name" :props="props">
                {{ col.label }}
              </q-th>
              <q-th auto-width>Acciones</q-th>
            </q-tr>
          </template>

          <template v-slot:body="props">
            <q-tr :props="props">
              <q-td key="orden" :props="props">
                <div class="text-weight-bold">#{{ props.row.orden }}</div>
              </q-td>
              <q-td key="cliente" :props="props">{{ props.row.cliente }}</q-td>
              <q-td key="fecha" :props="props">{{ formatDate(props.row.fecha) }}</q-td>
              <q-td key="numeroCaja" :props="props">{{ props.row.numeroCaja }}</q-td>
              <q-td key="dimensiones" :props="props">
                {{ props.row.caja.largo }} × {{ props.row.caja.ancho }} × {{ props.row.caja.alto }} cm
              </q-td>
              <q-td key="peso" :props="props">{{ props.row.caja.peso }} kg</q-td>
              <q-td key="pesoVolumetrico" :props="props">
                <span :class="props.row.caja.pesoVolumetrico > 30 ? 'text-negative' : ''">
                  {{ props.row.caja.pesoVolumetrico }} kg
                </span>
                <q-badge v-if="props.row.caja.pesoVolumetrico > 30" color="negative" class="q-ml-xs">
                  Excesivo
                </q-badge>
              </q-td>
              <q-td key="paqueteria" :props="props">
                <q-badge :color="props.row.paqueteria === 'Estafeta' ? 'purple' : 'orange'">
                  {{ props.row.paqueteria }}
                </q-badge>
              </q-td>
              <q-td key="estatus" :props="props">
                <q-badge :color="getStatusColor(props.row.estatus)">
                  {{ getStatusText(props.row.estatus) }}
                </q-badge>
              </q-td>
              <q-td auto-width>
                <q-btn size="sm" color="info" round dense icon="visibility"
                  @click="verDetallesOrden(props.row.ordenOriginal)">
                  <q-tooltip>Ver detalles de la orden</q-tooltip>
                </q-btn>
              </q-td>
            </q-tr>
          </template>

          <template v-slot:no-data>
            <div class="full-width row flex-center q-pa-md text-grey-8">
              <q-icon name="inventory_2" size="2em" class="q-mr-sm" />
              No hay órdenes con paquetería registradas para esta fecha
            </div>
          </template>
        </q-table>
      </q-card-section>
    </q-card>

    <!-- Modal de detalles de orden -->
    <q-dialog v-model="modalDetalles" persistent>
      <q-card style="min-width: 350px; max-width: 800px; width: 90vw">
        <q-card-section class="row items-center q-pb-none bg-primary text-white">
          <div class="text-h6">Detalles de Orden #{{ ordenSeleccionada?.orden }}</div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section v-if="ordenSeleccionada">
          <div class="row q-mb-md">
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Cliente</div>
              <div>{{ ordenSeleccionada.cliente }}</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Fecha</div>
              <div>{{ formatDate(ordenSeleccionada.fecha) }}</div>
            </div>
          </div>

          <div class="row q-mb-md">
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Paquetería</div>
              <q-badge :color="ordenSeleccionada.paqueteria === 'Estafeta' ? 'purple' : 'orange'" class="q-pa-xs">
                {{ ordenSeleccionada.paqueteria }}
              </q-badge>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Estado</div>
              <q-badge :color="getStatusColor(ordenSeleccionada.estatus)">
                {{ getStatusText(ordenSeleccionada.estatus) }}
              </q-badge>
            </div>
          </div>

          <div class="text-subtitle1 text-weight-bold q-mb-sm">Cajas registradas</div>
          <q-table :rows="ordenSeleccionada.cajas" :columns="columnsCajas" row-key="id" dense hide-pagination
            :pagination="{ rowsPerPage: 0 }">
            <template v-slot:body="props">
              <q-tr :props="props">
                <q-td key="numero" :props="props">{{ props.rowIndex + 1 }}</q-td>
                <q-td key="dimensiones" :props="props">
                  {{ props.row.largo }} × {{ props.row.ancho }} × {{ props.row.alto }} cm
                </q-td>
                <q-td key="peso" :props="props">{{ props.row.peso }} kg</q-td>
                <q-td key="pesoVolumetrico" :props="props">
                  <span :class="props.row.pesoVolumetrico > 30 ? 'text-negative' : ''">
                    {{ props.row.pesoVolumetrico }} kg
                  </span>
                  <q-badge v-if="props.row.pesoVolumetrico > 30" color="negative" class="q-ml-xs">
                    Excesivo
                  </q-badge>
                </q-td>
              </q-tr>
            </template>
          </q-table>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cerrar" color="primary" v-close-popup />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { Notify } from "quasar";
//import { api } from "src/boot/axios";

// Variables reactivas
const ordenes = ref([]);
const loadingOrdenes = ref(false);
const selectedDate = ref(new Date().toISOString().split("T")[0]);
const searchOrden = ref("");
const modalDetalles = ref(false);
const ordenSeleccionada = ref(null);
const pagination = ref({
  rowsPerPage: 10
});

// Columnas para la tabla de órdenes (ahora con una fila por caja)
const columns = [
  { name: 'orden', label: 'Orden', field: 'orden', sortable: true, align: 'left' },
  { name: 'cliente', label: 'Cliente', field: 'cliente', sortable: true, align: 'left' },
  { name: 'fecha', label: 'Fecha', field: 'fecha', sortable: true, align: 'left' },
  { name: 'numeroCaja', label: 'Caja #', field: 'numeroCaja', sortable: true, align: 'center' },
  { name: 'dimensiones', label: 'Dimensiones', field: row => `${row.caja.largo} × ${row.caja.ancho} × ${row.caja.alto} cm`, sortable: false, align: 'center' },
  { name: 'peso', label: 'Peso Real', field: row => row.caja.peso, sortable: true, align: 'center' },
  { name: 'pesoVolumetrico', label: 'Peso Vol.', field: row => row.caja.pesoVolumetrico, sortable: true, align: 'center' },
  { name: 'paqueteria', label: 'Paquetería', field: 'paqueteria', sortable: true, align: 'center' },
  { name: 'estatus', label: 'Estado', field: 'estatus', sortable: true, align: 'center' }
];

// Columnas para la tabla de cajas en el modal
const columnsCajas = [
  { name: 'numero', label: 'Caja #', field: 'id', sortable: false, align: 'center' },
  { name: 'dimensiones', label: 'Dimensiones', field: row => `${row.largo} × ${row.ancho} × ${row.alto} cm`, sortable: false, align: 'center' },
  { name: 'peso', label: 'Peso Real', field: 'peso', sortable: true, align: 'center' },
  { name: 'pesoVolumetrico', label: 'Peso Volumétrico', field: 'pesoVolumetrico', sortable: true, align: 'center' }
];

// Transformar las órdenes para tener una fila por caja
const cajasPorOrden = computed(() => {
  const filas = [];

  ordenes.value.forEach(orden => {
    orden.cajas.forEach((caja, index) => {
      filas.push({
        cajaId: `${orden.id}-${index}`, // ID único para cada caja
        orden: orden.orden,
        cliente: orden.cliente,
        fecha: orden.fecha,
        numeroCaja: index + 1,
        caja: caja,
        paqueteria: orden.paqueteria,
        estatus: orden.estatus,
        ordenOriginal: orden // Referencia a la orden original completa
      });
    });
  });

  return filas;
});

// Filtrar órdenes según la búsqueda
// const filteredOrdenes = computed(() => {
//   if (!searchOrden.value) return cajasPorOrden.value;

//   const searchLower = searchOrden.value.toLowerCase();
//   return cajasPorOrden.value.filter(fila =>
//     fila.orden.toLowerCase().includes(searchLower) ||
//     fila.cliente.toLowerCase().includes(searchLower)
//   );
// });

// Función para cargar órdenes por fecha
const cargarOrdenesPorFecha = async () => {
  loadingOrdenes.value = true;
  try {
    // Simulación de carga de órdenes
    const mockOrdenes = [
      {
        id: 1,
        orden: '1234-5678',
        cliente: 'Juan Pérez',
        fecha: selectedDate.value,
        cajas: [
          { largo: 30, ancho: 20, alto: 10, peso: 2, pesoVolumetrico: 6 },
          { largo: 40, ancho: 30, alto: 20, peso: 3, pesoVolumetrico: 24 }
        ],
        paqueteria: 'FedEx',
        estatus: 'Listo para salida'
      },
      {
        id: 2,
        orden: '8765-4321',
        cliente: 'María García',
        fecha: selectedDate.value,
        cajas: [
          { largo: 25, ancho: 15, alto: 10, peso: 1.5, pesoVolumetrico: 3.75 }
        ],
        paqueteria: 'Estafeta',
        estatus: 'Entregado en bodega'
      },
      {
        id: 3,
        orden: '9876-5432',
        cliente: 'Carlos Rodríguez',
        fecha: selectedDate.value,
        cajas: [
          { largo: 50, ancho: 40, alto: 30, peso: 5, pesoVolumetrico: 40 },
          { largo: 20, ancho: 20, alto: 20, peso: 2, pesoVolumetrico: 3.2 },
          { largo: 35, ancho: 25, alto: 15, peso: 3, pesoVolumetrico: 5.25 },
          { largo: 45, ancho: 35, alto: 25, peso: 4, pesoVolumetrico: 15.75 }
        ],
        paqueteria: 'Estafeta',
        estatus: 'Pagado'
      },
      {
        id: 4,
        orden: '4567-8901',
        cliente: 'Ana Martínez',
        fecha: selectedDate.value,
        cajas: [
          { largo: 15, ancho: 10, alto: 5, peso: 0.5, pesoVolumetrico: 0.15 },
          { largo: 20, ancho: 15, alto: 10, peso: 1, pesoVolumetrico: 0.6 }
        ],
        paqueteria: 'FedEx',
        estatus: 'Entregado'
      }
    ];

    // Simular retraso de red
    setTimeout(() => {
      ordenes.value = mockOrdenes;
      Notify.create({
        color: "positive",
        message: `Órdenes cargadas para la fecha ${selectedDate.value}`,
        icon: "check_circle",
      });
      loadingOrdenes.value = false;
    }, 1000);

  } catch (error) {
    console.error("Error al cargar órdenes:", error);
    Notify.create({
      color: "negative",
      message: "Error al cargar órdenes",
      icon: "error",
    });
    loadingOrdenes.value = false;
  }
};

// Función para cargar órdenes de hoy
const cargarOrdenesHoy = () => {
  selectedDate.value = new Date().toISOString().split("T")[0];
  cargarOrdenesPorFecha();
};

// Función para formatear fechas
const formatDate = (date) => {
  const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
  return new Date(date).toLocaleDateString('es-ES', options);
};

// Función para ver detalles de una orden
const verDetallesOrden = (orden) => {
  ordenSeleccionada.value = orden;
  modalDetalles.value = true;
};

// Función para obtener el color del estado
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

// Función para obtener el texto del estado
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

// Cargar datos al montar el componente
onMounted(() => {
  cargarOrdenesHoy();
});
</script>

<style lang="scss" scoped>
.q-card {
  border-radius: 8px;
  transition: all 0.3s ease;

  &:hover {
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
  }
}
</style>
