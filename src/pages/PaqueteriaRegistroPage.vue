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
          { label: 'Tiendas', value: 'tiendas', icon: 'store' },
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
                    {{ ordenEncontrada.cantidad }} productos
                  </q-badge>
                </div>
                <div class="col-auto">
                  <q-badge :color="getStatusColor(ordenEncontrada.estatus)">
                    {{ getStatusText(ordenEncontrada.estatus) }}
                  </q-badge>
                </div>
                <div class="col-auto" v-if="mostrarFormulario">
                  <q-badge :color="exceso ? 'purple' : 'orange'">
                    {{ paqueteria }}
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
            <q-badge :color="exceso ? 'purple' : 'orange'" class="q-pa-sm">
              {{ paqueteria }}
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
                  <q-badge :color="hayPesoExcesivo ? 'negative' : 'primary'" class="q-pa-xs">
                    {{ hayPesoExcesivo ? 'Peso Excesivo' : 'Peso Normal' }}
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
                      step="0.1" @update:model-value="calcularPesoVolumetrico(index)" />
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

    <!-- Vista de Tiendas -->
    <div v-if="activeTab === 'tiendas'">
      <q-card class="q-mb-md">
        <q-card-section>
          <div class="text-subtitle1 text-weight-bold q-mb-sm">Registro para Tiendas</div>
          <div class="row q-col-gutter-md">
            <div class="col-12 col-md-6">
              <q-input v-model="tiendaData.nombreCliente" filled label="Nombre del Cliente"
                hint="Ingrese el nombre del cliente o destinatario"
                :rules="[val => !!val || 'El nombre es obligatorio']" />
            </div>
            <div class="col-12 col-md-6">
              <q-select v-model="tiendaData.tiendaSeleccionada" :options="tiendas" option-label="nombre"
                option-value="nombre" filled label="Tienda" hint="Seleccione la tienda de destino"
                :rules="[val => !!val || 'Seleccione una tienda']">
                <template v-slot:option="scope">
                  <q-item v-bind="scope.itemProps">
                    <q-item-section avatar>
                      <q-icon name="store" v-if="scope.opt.id !== 5" />
                      <q-icon name="mdi-package" color="positive" v-else />
                    </q-item-section>
                    <q-item-section>
                      <q-item-label>{{ scope.opt.nombre }}</q-item-label>
                      <q-item-label caption>{{ scope.opt.direccion }}</q-item-label>
                    </q-item-section>
                  </q-item>
                </template>
              </q-select>
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Formulario de Registro de Paquetes para Tiendas -->
      <div>
        <div class="row q-col-gutter-md q-mb-md">
          <div class="col-12 col-md-4">
            <q-input v-model.number="numeroCajasTienda" filled type="number" label="Número de Cajas" min="1"
              @update:model-value="actualizarCajasTienda" />
          </div>
          <div class="col-auto flex items-center">
            <q-badge :color="exceso ? 'purple' : 'orange'" class="q-pa-sm">
              {{ paqueteria }}
            </q-badge>
          </div>
        </div>

        <!-- Cards para cada caja -->
        <div class="row q-col-gutter-md">
          <div v-for="(caja, index) in cajasTienda" :key="index" class="col-12 col-md-6 col-lg-4 q-mb-md">
            <q-card :class="{ 'bg-red-1': hayPesoExcesivoTienda, 'bg-blue-1': !hayPesoExcesivoTienda }">
              <q-card-section>
                <div class="text-subtitle1 text-weight-bold q-mb-md flex justify-between items-center">
                  <span>Caja {{ index + 1 }} de {{ cajasTienda.length }}</span>
                  <q-badge :color="hayPesoExcesivoTienda ? 'negative' : 'primary'" class="q-pa-xs">
                    {{ hayPesoExcesivoTienda ? 'Peso Excesivo' : 'Peso Normal' }}
                  </q-badge>
                </div>

                <div class="row q-col-gutter-sm">
                  <div class="col-6">
                    <q-input v-model.number="caja.largo" filled dense type="number" label="Largo (cm)" min="1"
                      @update:model-value="calcularPesoVolumetricoTienda(index)" />
                  </div>
                  <div class="col-6">
                    <q-input v-model.number="caja.ancho" filled dense type="number" label="Ancho (cm)" min="1"
                      @update:model-value="calcularPesoVolumetricoTienda(index)" />
                  </div>
                </div>

                <div class="row q-col-gutter-sm q-mt-sm">
                  <div class="col-6">
                    <q-input v-model.number="caja.alto" filled dense type="number" label="Alto (cm)" min="1"
                      @update:model-value="calcularPesoVolumetricoTienda(index)" />
                  </div>
                  <div class="col-6">
                    <q-input v-model.number="caja.peso" filled dense type="number" label="Peso Real (kg)" min="0.1"
                      step="0.1" @update:model-value="calcularPesoVolumetricoTienda(index)" />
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
            <q-btn flat label="Limpiar" color="grey" @click="limpiarRegistroTienda" />
            <q-btn label="Guardar Registro" color="primary" @click="guardarRegistroTienda"
              :loading="loadingGuardarTienda" :disable="!tiendaData.nombreCliente || !tiendaData.tiendaSeleccionada" />
          </div>
        </div>
      </div>
    </div>

    <!-- Vista de Órdenes del Día -->
    <div v-if="activeTab === 'ordenes'">
      <ordenes-del-dia />
    </div>
  </q-page>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import { api } from "src/boot/axios";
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
const selectedDate = ref(new Date().toISOString().split("T")[0]);

// Variables para la vista de tiendas
const tiendaData = ref({
  nombreCliente: '',
  tiendaSeleccionada: null
});
const tiendas = ref([
  { id: 1, nombre: 'Peña 18', direccion: 'Omar' },
  { id: 2, nombre: 'Peña 13', direccion: 'Nicolas' },
  { id: 3, nombre: 'Carmen', direccion: 'Carlos' },
  { id: 4, nombre: 'Florida', direccion: 'Rolando' },
  { id: 5, nombre: 'Caja Rearmada', direccion: '...' },
  { id: 6, nombre: 'Articulo', direccion: 'Nelsón' },
]);
const numeroCajasTienda = ref(1);
const cajasTienda = ref([]);
const loadingGuardarTienda = ref(false);

// Verificar si hay alguna caja con peso volumétrico excesivo
const hayPesoExcesivo = computed(() => {
  let exceso = false;
  if (cajas.value.some(caja => parseFloat(caja.pesoVolumetrico) > 30)) {
    exceso = true;
  } else {
    if (cajas.value.some(caja => parseFloat(caja.peso) > 30)) {
      exceso = true;
    } else {
      exceso = false;
    }
  }
  return exceso;
});

watch(hayPesoExcesivo, (nuevoValor) => {
  if (nuevoValor) {
    paqueteria.value = 'Estafeta'
  } else {
    paqueteria.value = 'Fedex'
  }
});


// Verificar si hay alguna caja con peso volumétrico excesivo para tiendas
const hayPesoExcesivoTienda = computed(() => {
  let exceso = false;
  if (cajasTienda.value.some(caja => parseFloat(caja.pesoVolumetrico) > 30)) {
    exceso = true;
  } else if (cajasTienda.value.some(caja => parseFloat(caja.peso) > 30)) {
    exceso = true;
  } else {
    exceso = false;
  }
  return exceso;
});

// Observar cambios en hayPesoExcesivoTienda
watch(hayPesoExcesivoTienda, (nuevoValor) => {
  if (nuevoValor) {
    paqueteria.value = 'Estafeta';
  } else {
    paqueteria.value = 'Fedex';
  }
});

// Función para buscar una orden
const buscarOrden = async () => {
  if (!ordenBusqueda.value) return;

  loadingBusqueda.value = true;
  busquedaRealizada.value = false;
  ordenEncontrada.value = null;
  mostrarFormulario.value = false;
  cajas.value = [];

  try {
    const response = await api.get(`ordenesMedidas?orden=${ordenBusqueda.value}`);
    if (response.status === 200 || response.status === 201) {
      ordenEncontrada.value = response.data;
      busquedaRealizada.value = true;
      numeroCajas.value = parseInt(ordenEncontrada.value.cajas)
      ordenEncontrada.value.paqueteria = 'Fedex'
      Notify.create({
        color: "positive",
        message: `Orden #${ordenEncontrada.value.orden} encontrada`,
        icon: "check_circle",
      });
      actualizarCajas()
      loadingBusqueda.value = false;
    }

  } catch (error) {
    //console.error("Error al buscar la orden:", error.response.data);
    busquedaRealizada.value = true;

    Notify.create({
      color: "negative",
      message: error.response.data.mensaje,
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
  //numeroCajas.value = 4; // Establecer 4 cajas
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
        num_caja: i + 1,
        pesoVolumetrico: 0.00
      });
    }
  }
  // Si hay menos cajas que antes, eliminar las sobrantes
  else if (num < cajas.value.length) {
    cajas.value = cajas.value.slice(0, num);
  }
};
const exceso = ref(false)
const paqueteria = ref('Fedex')
// Función para calcular el peso volumétrico
const calcularPesoVolumetrico = (index) => {
  const caja = cajas.value[index];

  if (caja.largo && caja.ancho && caja.alto) {
    const volumen = (caja.largo * caja.ancho * caja.alto) / 5000;
    caja.pesoVolumetrico = parseFloat(volumen.toFixed(2));

    // Notificar si el peso volumétrico es excesivo
    if ((volumen > 30 && !caja.notificado)) {
      caja.notificado = true;
      paqueteria.value = 'Estafeta'
      exceso.value = true
      Notify.create({
        color: "negative",
        message: `¡Atención! La caja ${index + 1} tiene un peso volumétrico excesivo (${volumen.toFixed(2)} kg)`,
        icon: "warning",
        timeout: 3000
      });
    } else {
      if (parseFloat(caja.peso) > 30) {
        caja.notificado = true;
        paqueteria.value = 'Estafeta'
        exceso.value = true
      }
    }
  } else {
    //exceso.value = false
    caja.pesoVolumetrico = 0;
  }
};

// Función para cancelar el registro
const cancelarRegistro = () => {
  mostrarFormulario.value = false;
  cajas.value = [];
};

// Función para guardar el registro
const guardarRegistro = async () => {
  //Validar que todas las cajas tengan datos completos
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
    let data = {
      id: ordenEncontrada.value.id,
      cliente: "",
      tienda: "",
      medidas: cajas.value,
      paqueteria: paqueteria.value,
      cant_cajas: cajas.value.length,
      exceso: exceso.value ? 1 : 0
    }

    const response = await api.post(`ordenesMedidas`, data);
    if (response.status === 200 || response.status === 201) {
      Notify.create({
        color: "positive",
        message: `Cajas registradas correctamente para la orden #${ordenEncontrada.value.orden}`,
        icon: "check_circle",
      });

      // Limpiar el formulario
      limpiarBusqueda();

      loadingGuardar.value = false;
    }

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

// Función para actualizar el número de cajas para tiendas
const actualizarCajasTienda = () => {
  const num = Math.max(1, numeroCajasTienda.value || 1);

  // Si hay más cajas que antes, agregar nuevas
  if (num > cajasTienda.value.length) {
    for (let i = cajasTienda.value.length; i < num; i++) {
      cajasTienda.value.push({
        largo: null,
        ancho: null,
        alto: null,
        peso: null,
        num_caja: i + 1,
        pesoVolumetrico: 0.00
      });
    }
  }
  // Si hay menos cajas que antes, eliminar las sobrantes
  else if (num < cajasTienda.value.length) {
    cajasTienda.value = cajasTienda.value.slice(0, num);
  }
};

// Función para calcular el peso volumétrico para tiendas
const calcularPesoVolumetricoTienda = (index) => {
  const caja = cajasTienda.value[index];

  if (caja.largo && caja.ancho && caja.alto) {
    const volumen = (caja.largo * caja.ancho * caja.alto) / 5000;
    caja.pesoVolumetrico = parseFloat(volumen.toFixed(2));

    // Notificar si el peso volumétrico es excesivo
    if ((volumen > 30 && !caja.notificado)) {
      caja.notificado = true;
      paqueteria.value = 'Estafeta';
      exceso.value = true;
      Notify.create({
        color: "negative",
        message: `¡Atención! La caja ${index + 1} tiene un peso volumétrico excesivo (${volumen.toFixed(2)} kg)`,
        icon: "warning",
        timeout: 3000
      });
    } else if (parseFloat(caja.peso) > 30) {
      caja.notificado = true;
      paqueteria.value = 'Estafeta';
      exceso.value = true;
    }
  } else {
    caja.pesoVolumetrico = 0;
  }
};

// Función para limpiar el registro de tiendas
const limpiarRegistroTienda = () => {
  tiendaData.value = {
    nombreCliente: '',
    tiendaSeleccionada: null
  };
  numeroCajasTienda.value = 1;
  cajasTienda.value = [];
  actualizarCajasTienda();
};

// Función para guardar el registro de tiendas
const guardarRegistroTienda = async () => {
  // Validar que todas las cajas tengan datos completos
  const cajasIncompletas = cajasTienda.value.some(caja =>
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

  if (!tiendaData.value.nombreCliente || !tiendaData.value.tiendaSeleccionada) {
    Notify.create({
      color: "warning",
      message: "Complete la información del cliente y la tienda",
      icon: "warning",
    });
    return;
  }

  loadingGuardarTienda.value = true;

  try {
    let data = {
      id: null,
      cliente: tiendaData.value.nombreCliente,
      tienda: tiendaData.value.tiendaSeleccionada.nombre,
      medidas: cajasTienda.value,
      paqueteria: paqueteria.value,
      cant_cajas: cajasTienda.value.length,
      exceso: exceso.value ? 1 : 0
    };
    // Aquí puedes ajustar el endpoint según tu API
    const response = await api.post(`ordenesMedidas`, data);

    if (response.status === 200 || response.status === 201) {
      Notify.create({
        color: "positive",
        message: `Cajas registradas correctamente para ${tiendaData.value.nombreCliente} en ${tiendaData.value.tiendaSeleccionada.nombre}`,
        icon: "check_circle",
      });

      // Limpiar el formulario
      limpiarRegistroTienda();
    }
  } catch (error) {
    console.error("Error al guardar el registro:", error);

    Notify.create({
      color: "negative",
      message: "Error al guardar el registro de paquetes para tienda",
      icon: "error",
    });
  } finally {
    loadingGuardarTienda.value = false;
  }
};

// Función para manejar el cambio de pestaña
const handleTabChange = (tab) => {
  if (tab === 'ordenes') {
    cargarOrdenesHoy();
  } else if (tab === 'tiendas') {
    // Inicializar la vista de tiendas
    limpiarRegistroTienda();
    actualizarCajasTienda();
  }
};


// Función para cargar órdenes de hoy
const cargarOrdenesHoy = () => {
  selectedDate.value = new Date().toISOString().split("T")[0];
};

// Función para cargar tiendas desde API (opcional)
/*const cargarTiendas = async () => {
  try {
    const response = await api.get('tiendas');
    if (response.status === 200) {
      tiendas.value = response.data;
    }
  } catch (error) {
    console.error("Error al cargar tiendas:", error);
    Notify.create({
      color: "negative",
      message: "Error al cargar la lista de tiendas",
      icon: "error",
    });
  }
};*/

// Inicializar al montar el componente
// onMounted(() => {
//   //actualizarCajasTienda();
//   // Cargar lista de tiendas desde API si es necesario
//   // cargarTiendas();
// });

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
