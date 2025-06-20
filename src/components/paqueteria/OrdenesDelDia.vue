<template>
  <div>
    <q-card>
      <q-card-section>
        <div class="row items-center justify-between q-mb-md">
          <div class="text-subtitle1 text-weight-bold">Órdenes del Día con Paquetería</div>
          <div class="row q-gutter-sm">
            <q-input v-model="selectedDate" filled dense type="date" label="Filtrar por fecha">
              <template v-slot:append>
                <q-btn round dense flat icon="search" color="primary" @click="cargarOrdenesPorFecha(selectedDate)"
                  :loading="loadingOrdenes" />
              </template>
            </q-input>
            <q-btn label="Hoy" color="primary" @click="cargarOrdenesHoy" :loading="loadingOrdenes" />
            <q-btn icon="print" color="secondary" @click="imprimirReporte" />
          </div>
        </div>

        <q-input v-model="searchOrden" filled dense placeholder="Buscar por número de orden o cliente" class="q-mb-md">
          <template v-slot:prepend>
            <q-icon name="search" />
          </template>
        </q-input>

        <q-table :rows="ordenes" :columns="columns" row-key="id" :loading="loadingOrdenes" :filter="searchOrden"
          :pagination="pagination" binary-state-sort>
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
                <div class="text-weight-bold">
                  <span v-if="props.row.cliente === null || props.row.cliente === ''">
                    #{{ props.row.orden }}
                  </span>
                  <span v-else>
                    {{ props.row.tienda }}
                  </span>
                </div>
              </q-td>
              <q-td key="nombres" :props="props">
                <span v-if="props.row.cliente === null || props.row.cliente === ''">
                  {{ props.row.nombres }}
                </span>
                <span v-else>
                  {{ props.row.cliente }}
                </span>
              </q-td>
              <q-td key="cajas" :props="props">{{ props.row.num_caja }}/{{ props.row.cant_cajas }}</q-td>
              <q-td key="dimensiones" :props="props">
                {{ props.row.largo }} × {{ props.row.ancho }} × {{ props.row.alto }} cm
              </q-td>
              <q-td key="peso" :props="props">{{ props.row.peso }} kg</q-td>
              <q-td key="peso_volumetrico" :props="props">
                <span :class="props.row.peso_volumetrico > 30 ? 'text-negative' : ''">
                  {{ props.row.peso_volumetrico }} kg
                </span>
                <q-badge v-if="props.row.peso_volumetrico > 30" color="negative" class="q-ml-xs">
                  Excesivo
                </q-badge>
              </q-td>
              <q-td key="paqueteria" :props="props">
                <q-badge :color="props.row.paqueteria === 'Estafeta' ? 'purple' : 'orange'" class="q-pa-xs">
                  {{ props.row.paqueteria }}
                </q-badge>
              </q-td>
              <q-td key="estatus" :props="props">
                <q-badge :color="getStatusColor(props.row.estatus)">
                  {{ getStatusText(props.row.estatus) }}
                </q-badge>
              </q-td>
              <q-td auto-width>
                <div class="row q-gutter-xs">
                  <q-btn size="sm" color="info" round dense icon="visibility" @click="verDetallesOrden(props.row)">
                    <q-tooltip>Ver detalles de la orden</q-tooltip>
                  </q-btn>
                  <q-btn size="sm" color="positive" round dense icon="check_circle"
                    v-if="props.row.estatus === 'Entregado en bodega' && !props.row.entregado"
                    @click="marcarComoEntregado(props.row)">
                    <q-tooltip>Marcar como entregado</q-tooltip>
                  </q-btn>
                </div>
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
          <q-btn icon="close" flat round dense @click="cerrarModalDetalles" />
        </q-card-section>

        <q-card-section v-if="ordenSeleccionada">
          <div class="row q-mb-md">
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Cliente</div>
              <div>{{ detailOrden.cliente ? detailOrden.cliente : detailOrden.nombres }}</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Fecha</div>
              <div>{{ formatDate(detailOrden.created_at) }}</div>
            </div>
          </div>

          <div class="row q-mb-md">
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">#ORDEN</div>
              <div>{{ detailOrden.tienda ? detailOrden.tienda : detailOrden.orden }}</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-subtitle2">Estado</div>
              <q-badge :color="getStatusColor(ordenSeleccionada.estatus)">
                {{ getStatusText(ordenSeleccionada.estatus) }}
              </q-badge>
            </div>
          </div>

          <div class="text-subtitle1 text-weight-bold q-mb-sm">Información de Paquetería</div>
          <div class="row q-col-gutter-md q-mb-md">
            <div class="col-12 col-md-6">
              <q-list dense>
                <q-item>
                  <q-item-section>
                    <q-item-label caption>Servicio de Paquetería</q-item-label>
                    <q-item-label>
                      <q-badge :color="detailOrden.paqueteria === 'Estafeta' ? 'red' : 'purple'" class="q-pa-xs">
                        {{ detailOrden.paqueteria }}
                      </q-badge>
                    </q-item-label>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>
            <div class="col-12 col-md-6">
              <q-list dense>
                <q-item>
                  <q-item-section>
                    <q-item-label caption>Número de cajas</q-item-label>
                    <q-item-label>{{ ordenSeleccionada.length }}</q-item-label>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>
          </div>

          <div class="text-subtitle1 text-weight-bold q-mb-sm">Dimensiones y Peso</div>
          <q-list>
            <q-expansion-item v-for="medidas in ordenSeleccionada" :key="medidas.id" popup icon="mdi-package"
              :label="`Caja #${medidas.num_caja}`">
              <q-separator />
              <q-card>
                <q-card-section>
                  <div class="row">
                    <div class="col-12 col-md-6">
                      <q-list dense>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Dimensiones</q-item-label>
                            <q-item-label>{{ medidas.largo }} × {{ medidas.ancho }} × {{
                              medidas.alto
                              }}
                              cm</q-item-label>
                          </q-item-section>
                        </q-item>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Peso Real</q-item-label>
                            <q-item-label>{{ medidas.peso }} kg</q-item-label>
                          </q-item-section>
                        </q-item>
                      </q-list>
                    </div>
                    <div class="col-12 col-md-6">
                      <q-list dense>
                        <q-item>
                          <q-item-section>
                            <q-item-label caption>Peso Volumétrico</q-item-label>
                            <q-item-label>{{ medidas.peso_volumetrico }} kg</q-item-label>
                          </q-item-section>
                        </q-item>
                      </q-list>
                    </div>
                  </div>
                </q-card-section>
              </q-card>
            </q-expansion-item>
          </q-list>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cerrar" color="primary" @click="cerrarModalDetalles" />
          <q-btn
            v-if="ordenSeleccionada && ordenSeleccionada.estatus === 'Entregado en bodega' && !ordenSeleccionada.entregado"
            flat label="Marcar como entregado" color="positive" @click="marcarComoEntregadoDesdeDetalle()" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Modal de confirmación de entrega -->
    <modal-confirm-entrega :modal="modalConfirm" :entrega="ordenSeleccionada" :loading="loadingEntrega"
      @close="cerrarModalConfirm" @entrega-confirmada="confirmarEntrega" />

    <!-- Contenido oculto para impresión -->
    <div class="print-only" ref="printSection">
      <div class="print-header">
        <div class="print-title">Órdenes del Día con Paquetería</div>
        <div class="print-date">Filtro por fecha: {{ selectedDate }}</div>
      </div>

      <table class="print-table">
        <thead>
          <tr>
            <th>Orden </th>
            <th>Cliente</th>
            <th>Cajas</th>
            <th>Dimensiones</th>
            <th>Peso Real</th>
            <th>Peso Vol.</th>
            <th>Paquetería</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="orden in ordenes" :key="orden.id">
            <td>
              <span v-if="orden.cliente">
                #{{ orden.orden }} {{ orden.tienda }}
              </span>
              <span v-else>
                {{ orden.tienda }}
              </span>
            </td>
            <td>{{ orden.nombres }}</td>
            <td>{{ orden.num_caja }}</td>
            <td>{{ orden.largo }} × {{ orden.ancho }} × {{ orden.alto }} cm</td>
            <td>{{ orden.peso }} kg</td>
            <td :class="{ 'excesivo': orden.peso_volumetrico > 30 }">
              {{ orden.peso_volumetrico }} kg
            </td>
            <td>
              <span :class="['paqueteria-badge', orden.paqueteria === 'Estafeta' ? 'estafeta' : 'fedex']">
                {{ orden.paqueteria }}
              </span>
            </td>
            <td>
              <span :class="['estado-badge', getStatusClass(orden.estatus)]">
                {{ getStatusText(orden.estatus) }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="print-footer">
        <div>Records por página: {{ pagination.rowsPerPage }}</div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { Notify } from "quasar";
import { api } from "src/boot/axios";
import modalConfirmEntrega from "src/components/entregas/modalConfirmEntrega.vue";

// Variables reactivas
const ordenes = ref([]);
const loadingOrdenes = ref(false);
const selectedDate = ref(new Date().toISOString().split("T")[0]);
const searchOrden = ref("");
const modalDetalles = ref(false);
const modalConfirm = ref(false);
const ordenSeleccionada = ref(null);
const loadingEntrega = ref(false);
const pagination = ref({
  rowsPerPage: 10
});

// Columnas para la tabla de órdenes
const columns = [
  { name: 'orden', label: 'Orden', field: 'orden', sortable: true, align: 'left' },
  { name: 'nombres', label: 'Cliente', field: 'nombres', sortable: true, align: 'left' },
  { name: 'cajas', label: 'Cajas', field: 'cajas', sortable: true, align: 'center' },
  { name: 'dimensiones', label: 'Dimensiones', field: row => `${row.largo} × ${row.ancho} × ${row.alto} cm`, sortable: false, align: 'center' },
  { name: 'peso', label: 'Peso Real', field: 'peso', sortable: true, align: 'center' },
  { name: 'peso_volumetrico', label: 'Peso Vol.', field: 'peso_volumetrico', sortable: true, align: 'center' },
  { name: 'paqueteria', label: 'Paquetería', field: 'paqueteria', sortable: true, align: 'center' },
  { name: 'estatus', label: 'Estado', field: 'estatus', sortable: true, align: 'center' }
];

onMounted(() => {
  cargarOrdenesHoy();
});

// Función para cargar órdenes por fecha
const cargarOrdenesPorFecha = async (fecha) => {
  loadingOrdenes.value = true;
  try {
    const response = await api.get(`ordenesMedidas?fecha=${fecha}`);
    if (response.status === 200 || response.status === 201) {
      ordenes.value = response.data.data;
      Notify.create({
        color: "positive",
        message: `Órdenes cargadas para la fecha ${selectedDate.value}`,
        icon: "check_circle",
      });
      loadingOrdenes.value = false;
    }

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
  cargarOrdenesPorFecha(selectedDate.value);
};

// Función para formatear fechas
const formatDate = (dateString) => {
  if (!dateString) return '';

  const date = new Date(dateString);
  const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
  return date.toLocaleDateString('es-ES', options);
};

const detailOrden = ref(null)
// Función para ver detalles de una orden
const verDetallesOrden = (item) => {
  detailOrden.value = item;
  let data = ordenes.value.filter(orden => orden.orden === item.orden);
  console.log(data);
  ordenSeleccionada.value = data;
  modalDetalles.value = true;
};

const cerrarModalDetalles = () => {
  modalDetalles.value = false;
  ordenSeleccionada.value = null;
  detailOrden.value = null;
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
    case "Esperando por guia":
      return "blue-7";
    default:
      return "grey";
  }
}

// Función para obtener la clase CSS del estado para impresión
function getStatusClass(status) {
  switch (status) {
    case "Pagado":
      return "en-recoleccion";
    case "Listo para salida":
      return "empacado";
    case "Entregado en bodega":
      return "en-ruta";
    case "Entregado":
      return "entregado";
    case "Esperando por guia":
      return "esperando-guia";
    default:
      return "desconocido";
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
    case "Esperando por guia":
      return "Esperando Guía";
    default:
      return status || "Desconocido";
  }
}

// Función para imprimir el reporte
const imprimirReporte = () => {
  // Crear un iframe oculto para la impresión
  const printFrame = document.createElement('iframe');
  printFrame.style.position = 'absolute';
  printFrame.style.width = '0';
  printFrame.style.height = '0';
  printFrame.style.border = '0';
  document.body.appendChild(printFrame);

  // Escribir el contenido HTML en el iframe
  const printContent = `
    <!DOCTYPE html>
    <html>
    <head>
      <title>Reporte de Órdenes - ${selectedDate.value}</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          margin: 20px;
          color: #333;
        }
        .print-header {
          display: flex;
          justify-content: space-between;
          margin-bottom: 20px;
          border-bottom: 1px solid #ddd;
          padding-bottom: 10px;
        }
        .print-title {
          font-size: 18px;
          font-weight: bold;
        }
        .print-date {
          font-size: 12px;
        }
        .print-table {
          width: 100%;
          border-collapse: collapse;
          margin-bottom: 20px;
        }
        .print-table th, .print-table td {
          border: 1px solid #ddd;
          padding: 3px;
          text-align: left;
          font-size: 0.8rem;
        }
        .print-table th {
          background-color: #f5f5f5;
          font-weight: bold;
        }
        .print-table tr:nth-child(even) {
          background-color: #f9f9f9;
        }
        .excesivo {
          color: #C10015;
          font-weight: bold;
        }
        .paqueteria-badge {
          display: inline-block;
          padding: 3px 6px;
          border-radius: 5px;
          font-weight: bold;
          font-size: 0.8rem;
        }
        .estafeta {
          background-color: #8A2BE2;
          color: white;
        }
        .fedex {
          background-color: #FFA500;
          color: white;
        }
        .estado-badge {
          display: inline-block;
          padding: 3px 6px;
          border-radius: 5px;
          font-weight: bold;
          font-size: 0.8rem;
        }
        .en-recoleccion {
          background-color: #FFA500;
          color: white;
        }
        .empacado {
          background-color: #00BFFF;
          color: white;
        }
        .en-ruta {
          background-color: #008000;
          color: white;
        }
        .entregado {
          background-color: #008000;
          color: white;
        }
        .esperando-guia {
          background-color: #0000FF;
          color: white;
        }
        .desconocido {
          background-color: #808080;
          color: white;
          font-style: italic;
        }
      </style>
    </head>
    <body>
      <div class="print-header">
        <div class="print-title">Reporte de Órdenes</div>
        <div class="print-date">Fecha: ${selectedDate.value}</div>
      </div>
      <table class="print-table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Orden</th>
            <th>Cliente</th>
            <th>Cajas</th>
            <th>Dimensiones</th>
            <th>Peso Real</th>
            <th>Peso Vol.</th>
            <th>Paquetería</th>
          </tr>
        </thead>
        <tbody>
          ${ordenes.value
      .map(
        (orden) => `
            <tr>
              <td>${formatDate(orden.created_at)}</td>
              <td >${orden.cliente ? `${orden.tienda}` : `#${orden.orden}`} </td>
              <td>${orden.cliente ? `${orden.cliente}` : orden.nombres}</td>
              <td>${orden.num_caja}/${orden.cant_cajas}</td>
              <td>${orden.largo} × ${orden.ancho} × ${orden.alto} cm</td>
              <td>${orden.peso} kg</td>
              <td>${orden.peso_volumetrico} kg</td>
              <td><span class="paqueteria-badge ${orden.paqueteria.toLowerCase()}">${orden.paqueteria}</span></td>
            </tr>
          `
      )
      .join('')}
        </tbody>
      </table>
    </body>
    </html>
  `;

  printFrame.contentDocument.write(printContent);
  printFrame.contentWindow.print();
};

</script>

<style lang="scss" scoped>
.q-card {
  border-radius: 8px;
  transition: all 0.3s ease;

  &:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
  }
}

.print-only {
  display: none;
}

@media print {
  .print-only {
    display: block;
  }
}
</style>
