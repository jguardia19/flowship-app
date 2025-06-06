<template>
  <q-page padding>
    <div class="row q-mb-md items-center justify-between">
      <div>
        <div class="text-h5 text-weight-bold">Registro de Paquetería</div>
        <div class="text-caption text-grey-7">{{ formattedCurrentDate }}</div>
      </div>
      <div>
        <q-btn-toggle v-model="activeTab" toggle-color="primary" :options="[
          { label: 'Registro', value: 'registro', icon: 'add_box' },
          { label: 'Órdenes del Día', value: 'ordenes', icon: 'list_alt' }
        ]" @update:model-value="handleTabChange" class="q-mb-md" spread no-caps rounded unelevated />
      </div>
    </div>

    <!-- Vista de Registro -->
    <div v-if="activeTab === 'registro'">
      <!-- Buscador de Orden -->
      <q-card class="q-mb-md">
        <q-card-section>
          <div class="text-subtitle1 text-weight-bold q-mb-sm">Buscar Orden</div>
          <div class="row q-col-gutter-md">
            <div class="col-12 col-md-6">
              <q-input v-model="ordenBusqueda" filled label="Número de Orden"
                hint="Ingrese el número de orden (ej: 4585-78)" @keyup.enter="buscarOrden" :loading="loadingBusqueda">
                <template v-slot:append>
                  <q-btn round dense flat icon="search" color="primary" @click="buscarOrden"
                    :loading="loadingBusqueda" />
                </template>
              </q-input>
            </div>
            <div class="col-12 col-md-6 flex items-center">
              <q-btn label="Buscar Orden" color="primary" class="q-ml-sm" @click="buscarOrden"
                :loading="loadingBusqueda" :disable="!ordenBusqueda" />
              <q-btn label="Limpiar" color="grey" flat class="q-ml-sm" @click="limpiarBusqueda"
                :disable="!ordenBusqueda && !ordenEncontrada" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Información de la Orden Encontrada -->
      <q-card v-if="ordenEncontrada" class="q-mb-md bg-blue-1">
        <q-card-section>
          <div class="row items-center">
            <div class="col-auto q-mr-md">
              <q-icon name="inventory_2" size="3em" color="primary" />
            </div>
            <div class="col">
              <div class="text-h6">Orden #{{ ordenEncontrada.orden }}</div>
              <div class="text-subtitle2">Cliente: {{ ordenEncontrada.nombres }}</div>
              <div class="row q-col-gutter-md q-mt-sm">
                <div class="col-auto">
                  <q-badge color="secondary">
                    {{ ordenEncontrada.cantidad_productos }} productos
                  </q-badge>
                </div>
                <div class="col-auto">
                  <q-badge :color="getStatusColor(ordenEncontrada.estatus)">
                    {{ getStatusText(ordenEncontrada.estatus) }}
                  </q-badge>
                </div>
                <div class="col-auto" v-if="mostrarFormulario">
                  <q-badge :color="numeroCajas > 3 ? 'purple' : 'orange'">
                    {{ numeroCajas > 3 ? 'Paquetería Estafeta' : 'Paquetería FedEx' }}
                  </q-badge>
                </div>
              </div>
            </div>
            <div class="col-auto">
              <q-btn label="Registrar Paquetes" color="primary" @click="mostrarFormularioPaquetes"
                v-if="!mostrarFormulario" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Formulario de Registro de Paquetes -->
      <div v-if="mostrarFormulario && ordenEncontrada">
        <div class="row q-col-gutter-md q-mb-md">
          <div class="col-12 col-md-4">
            <q-input v-model.number="numeroCajas" filled type="number" label="Número de Cajas" min="1"
              @update:model-value="actualizarCajas" />
          </div>
          <div class="col-auto flex items-center">
            <q-badge :color="numeroCajas > 3 ? 'purple' : 'orange'" class="q-pa-sm">
              {{ numeroCajas > 3 ? 'Paquetería Estafeta' : 'Paquetería FedEx' }}
            </q-badge>
          </div>
        </div>

        <!-- Cards para cada caja -->
        <div class="row q-col-gutter-md">
          <div v-for="(caja, index) in cajas" :key="index" class="col-12 col-md-6 col-lg-4 q-mb-md">
            <q-card :class="{ 'bg-red-1': hayPesoExcesivo, 'bg-blue-1': !hayPesoExcesivo }">
              <q-card-section>
                <div class="text-subtitle1 text-weight-bold q-mb-md flex justify-between items-center">
                  <span>Caja {{ index + 1 }} de {{ cajas.length }}</span>
                  <q-badge :color="caja.pesoVolumetrico > 30 ? 'negative' : 'primary'" class="q-pa-xs">
                    {{ caja.pesoVolumetrico > 30 ? 'Peso Excesivo' : 'Peso Normal' }}
                  </q-badge>
                </div>

                <div class="row q-col-gutter-sm">
                  <div class="col-6">
                    <q-input v-model.number="caja.largo" filled dense type="number" label="Largo (cm)" min="1"
                      @update:model-value="calcularPesoVolumetrico(index)" />
                  </div>
                  <div class="col-6">
                    <q-input v-model.number="caja.ancho" filled dense type="number" label="Ancho (cm)" min="1"
                      @update:model-value="calcularPesoVolumetrico(index)" />
                  </div>
                </div>

                <div class="row q-col-gutter-sm q-mt-sm">
                  <div class="col-6">
                    <q-input v-model.number="caja.alto" filled dense type="number" label="Alto (cm)" min="1"
                      @update:model-value="calcularPesoVolumetrico(index)" />
                  </div>
                  <div class="col-6">
                    <q-input v-model.number="caja.peso" filled dense type="number" label="Peso Real (kg)" min="0.1"
                      step="0.1" />
                  </div>
                </div>

                <div class="row q-mt-md">
                  <div class="col-12">
                    <q-input v-model="caja.pesoVolumetrico" filled dense readonly
                      :color="caja.pesoVolumetrico > 30 ? 'negative' : 'primary'" label="Peso Volumétrico (kg)"
                      hint="(Largo × Ancho × Alto) ÷ 5000">
                      <template v-slot:append>
                        <q-icon :name="caja.pesoVolumetrico > 30 ? 'warning' : 'calculate'"
                          :color="caja.pesoVolumetrico > 30 ? 'negative' : 'primary'" />
                      </template>
                    </q-input>
                  </div>
                </div>
              </q-card-section>
            </q-card>
          </div>
        </div>

        <div class="row q-mt-lg">
          <div class="col-12 flex justify-end q-gutter-md">
            <q-btn flat label="Cancelar" color="grey" @click="cancelarRegistro" />
            <q-btn label="Guardar Registro" color="primary" @click="guardarRegistro" :loading="loadingGuardar" />
          </div>
        </div>
      </div>

      <!-- Mensaje cuando no hay orden -->
      <div v-if="!ordenEncontrada && busquedaRealizada" class="q-mt-lg flex flex-center column">
        <q-icon name="search_off" size="5em" color="grey-7" />
        <div class="text-h6 text-grey-7 q-mt-md">No se encontró la orden</div>
        <div class="text-body1 text-grey-7">Verifique el número e intente nuevamente</div>
      </div>
    </div>

    <!-- Vista de Órdenes del Día -->
    <div v-if="activeTab === 'ordenes'">
      <ordenes-del-dia />
    </div>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { Notify } from "quasar";
import OrdenesDelDia from 'src/components/paqueteria/OrdenesDelDia.vue';
//import { api } from "src/boot/axios";

// Variables reactivas
const activeTab = ref('registro');
const ordenBusqueda = ref("");
const ordenEncontrada = ref(null);
const loadingBusqueda = ref(false);
const loadingGuardar = ref(false);
const busquedaRealizada = ref(false);
const mostrarFormulario = ref(false);
const numeroCajas = ref(4); // Inicializar con 4 cajas
const cajas = ref([]);

// Variables para la vista de órdenes
const ordenes = ref([]);
const loadingOrdenes = ref(false);
const selectedDate = ref(new Date().toISOString().split("T")[0]);





// Fecha formateada
const formattedCurrentDate = computed(() => {
  const options = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  };
  return new Date().toLocaleDateString("es-ES", options);
});

// Verificar si hay alguna caja con peso volumétrico excesivo
const hayPesoExcesivo = computed(() => {
  return cajas.value.some(caja => parseFloat(caja.pesoVolumetrico) > 30);
});

// Función para buscar una orden
const buscarOrden = async () => {
  if (!ordenBusqueda.value) return;

  loadingBusqueda.value = true;
  busquedaRealizada.value = false;
  ordenEncontrada.value = null;
  mostrarFormulario.value = false;

  try {
    // En un entorno real, aquí se haría la llamada a la API
    // Para simular, vamos a crear una respuesta ficticia si el número coincide con el ejemplo
    if (ordenBusqueda.value === "4585-78") {
      // Simulación de respuesta exitosa
      setTimeout(() => {
        ordenEncontrada.value = {
          id: 123,
          orden: "4585-78",
          nombres: "Juan Pérez Rodríguez",
          cantidad_productos: 3,
          estatus: "Pagado",
          fecha_entrega: "2023-11-15"
        };

        busquedaRealizada.value = true;

        Notify.create({
          color: "positive",
          message: `Orden #${ordenEncontrada.value.orden} encontrada`,
          icon: "check_circle",
        });

        loadingBusqueda.value = false;
      }, 1000); // Simular retraso de red
    } else {
      // Simulación de búsqueda sin resultados
      setTimeout(() => {
        busquedaRealizada.value = true;

        Notify.create({
          color: "negative",
          message: "No se encontró la orden especificada",
          icon: "error",
        });

        loadingBusqueda.value = false;
      }, 1000);
    }
  } catch (error) {
    console.error("Error al buscar la orden:", error);
    busquedaRealizada.value = true;

    Notify.create({
      color: "negative",
      message: "Error al buscar la orden",
      icon: "error",
    });

    loadingBusqueda.value = false;
  }
};

// Función para limpiar la búsqueda
const limpiarBusqueda = () => {
  ordenBusqueda.value = "";
  ordenEncontrada.value = null;
  busquedaRealizada.value = false;
  mostrarFormulario.value = false;
  numeroCajas.value = 4; // Mantener 4 cajas
  cajas.value = [];
};

// Función para mostrar el formulario de paquetes
const mostrarFormularioPaquetes = () => {
  mostrarFormulario.value = true;
  numeroCajas.value = 4; // Establecer 4 cajas
  actualizarCajas();
};

// Función para actualizar el número de cajas
const actualizarCajas = () => {
  const num = Math.max(1, numeroCajas.value || 1);

  // Si hay más cajas que antes, agregar nuevas
  if (num > cajas.value.length) {
    for (let i = cajas.value.length; i < num; i++) {
      cajas.value.push({
        largo: null,
        ancho: null,
        alto: null,
        peso: null,
        pesoVolumetrico: "0.00"
      });
    }
  }
  // Si hay menos cajas que antes, eliminar las sobrantes
  else if (num < cajas.value.length) {
    cajas.value = cajas.value.slice(0, num);
  }
};
const paqueteria = ref('Fedex')
// Función para calcular el peso volumétrico
const calcularPesoVolumetrico = (index) => {
  const caja = cajas.value[index];

  if (caja.largo && caja.ancho && caja.alto) {
    // Fórmula: (Largo × Ancho × Alto) ÷ 5000
    const volumen = (caja.largo * caja.ancho * caja.alto) / 5000;
    caja.pesoVolumetrico = volumen.toFixed(2);

    // Notificar si el peso volumétrico es excesivo
    if (volumen > 30 && !caja.notificado) {
      caja.notificado = true;
      paqueteria.value = 'Estafeta'
      Notify.create({
        color: "negative",
        message: `¡Atención! La caja ${index + 1} tiene un peso volumétrico excesivo (${volumen.toFixed(2)} kg)`,
        icon: "warning",
        timeout: 3000
      });
    }
  } else {
    caja.pesoVolumetrico = "0.00";
  }
};

// Función para cancelar el registro
const cancelarRegistro = () => {
  mostrarFormulario.value = false;
  cajas.value = [];
};

// Función para guardar el registro
const guardarRegistro = async () => {
  // Validar que todas las cajas tengan datos completos
  const cajasIncompletas = cajas.value.some(caja =>
    !caja.largo || !caja.ancho || !caja.alto || !caja.peso
  );

  if (cajasIncompletas) {
    Notify.create({
      color: "warning",
      message: "Complete todos los datos de las cajas",
      icon: "warning",
    });
    return;
  }

  loadingGuardar.value = true;

  try {
    // const data = {
    //   orden_id: ordenEncontrada.value.id,
    //   numero_orden: ordenEncontrada.value.orden,
    //   cajas: cajas.value,
    //   paqueteria: numeroCajas.value > 3 ? 'Estafeta' : 'FedEx'
    // };

    // Simulación de guardado exitoso
    setTimeout(() => {
      Notify.create({
        color: "positive",
        message: `Paquetes registrados correctamente para la orden #${ordenEncontrada.value.orden}`,
        icon: "check_circle",
      });

      // Actualizar el estado de la orden
      ordenEncontrada.value.estatus = "Listo para salida";

      // Limpiar el formulario
      limpiarBusqueda();

      loadingGuardar.value = false;
    }, 1500);
  } catch (error) {
    console.error("Error al guardar el registro:", error);

    Notify.create({
      color: "negative",
      message: "Error al guardar el registro de paquetes",
      icon: "error",
    });

    loadingGuardar.value = false;
  }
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

// Inicializar al montar el componente
onMounted(() => {
  // Inicializar con 4 cajas vacías
  numeroCajas.value = 4;
  actualizarCajas();
});

// Función para manejar el cambio de pestaña
const handleTabChange = (tab) => {
  if (tab === 'ordenes') {
    cargarOrdenesHoy();
  }
};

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
        estatus: 'Entregado'
      }
    ];
    ordenes.value = mockOrdenes;
    Notify.create({
      color: "positive",
      message: `Órdenes cargadas para la fecha ${selectedDate.value}`,
      icon: "check_circle",
    });
  } catch (error) {
    console.error("Error al cargar órdenes:", error);
    Notify.create({
      color: "negative",
      message: "Error al cargar órdenes",
      icon: "error",
    });
  } finally {
    loadingOrdenes.value = false;
  }
};

// Función para cargar órdenes de hoy
const cargarOrdenesHoy = () => {
  selectedDate.value = new Date().toISOString().split("T")[0];
  cargarOrdenesPorFecha();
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

.bg-red-1 {
  background-color: #ffebee;
  border-left: 3px solid #f44336;
}

.bg-blue-1 {
  background-color: #e3f2fd;
  border-left: 3px solid #2196f3;
}
</style>
