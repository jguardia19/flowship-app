<template>
  <q-page padding>
    <div class="row q-mb-md items-center justify-between">
      <div>
        <div class="text-h5 text-weight-bold">Códigos Postales con Zona Extendida</div>
        <div class="text-caption text-grey-7">Consulta información sobre zonas extendidas y cargos adicionales</div>
      </div>
    </div>

    <!-- Tarjeta de búsqueda -->
    <q-card class="search-card q-mb-lg">
      <q-card-section>
        <div class="text-subtitle1 text-weight-bold q-mb-md">Buscar Código Postal</div>
        <div class="row q-col-gutter-md">
          <div class="col-12 col-md-6">
            <q-input v-model="codigoPostal" filled label="Código Postal"
              hint="Ingrese el código postal a consultar (5 dígitos)" mask="#####" :rules="[
                val => val && val.length === 5 || 'El código postal debe tener 5 dígitos'
              ]" @keyup.enter="buscarCodigoPostal" :loading="loading" clearable>
              <template v-slot:append>
                <q-btn round dense flat icon="search" color="primary" @click="buscarCodigoPostal" :loading="loading" />
              </template>
            </q-input>
          </div>
          <div class="col-12 col-md-6 flex items-center">
            <q-btn label="Buscar" color="primary" class="q-ml-sm" @click="buscarCodigoPostal" :loading="loading"
              :disable="!codigoPostal || codigoPostal.length !== 5" />
            <q-btn label="Limpiar" color="grey" flat class="q-ml-sm" @click="limpiarBusqueda"
              :disable="!codigoPostal && !resultadoBusqueda" />
          </div>
        </div>
      </q-card-section>
    </q-card>

    <!-- Resultados de la búsqueda -->
    <div v-if="resultadoBusqueda && resultadoBusqueda.existe">
      <q-card class="result-card">
        <q-card-section class="bg-primary text-white">
          <div class="text-h6">Información de Zona Extendida</div>
          <div class="text-subtitle2">Código Postal: {{ resultadoBusqueda.data.codigo_postal }}</div>
        </q-card-section>

        <q-card-section>
          <div class="row q-col-gutter-md">
            <div class="col-12 col-md-6">
              <q-list>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="schedule" color="primary" size="sm" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label caption>Horas estimadas de llegada</q-item-label>
                    <q-item-label class="text-weight-bold">{{ resultadoBusqueda.data.horas_estimada_de_llegada }}
                      horas</q-item-label>
                  </q-item-section>
                </q-item>
                <q-item>
                  <q-item-section avatar>
                    <q-icon name="payments" color="orange" size="sm" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label caption>Cargos adicionales</q-item-label>
                    <q-item-label class="text-weight-bold text-orange">
                      ${{ parseFloat(resultadoBusqueda.data.cargos_adicionales).toFixed(2) }} MXN
                    </q-item-label>
                  </q-item-section>
                </q-item>
              </q-list>
            </div>
            <div class="col-12 col-md-6">
              <q-card class="bg-blue-1">
                <q-card-section>
                  <div class="text-subtitle2 text-weight-bold text-primary">
                    <q-icon name="info" class="q-mr-xs" />
                    Información importante
                  </div>
                  <p class="text-body2 q-mt-sm">
                    Este código postal pertenece a una zona extendida, lo que implica tiempos de entrega más largos y
                    cargos
                    adicionales.
                    Asegúrese de informar al cliente sobre estos detalles antes de confirmar el envío.
                  </p>
                </q-card-section>
              </q-card>
            </div>
          </div>
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat color="positive" label="Imprimir información" icon="print" @click="imprimirInformacion" />
          <q-btn flat color="primary" label="Nueva búsqueda" icon="search" @click="limpiarBusqueda" />
        </q-card-actions>
      </q-card>
    </div>

    <!-- Mensaje cuando no se encuentra el código postal -->
    <div v-else-if="resultadoBusqueda && !resultadoBusqueda.existe">
      <q-card class="not-found-card">
        <q-card-section class="column items-center">
          <q-icon name="location_off" size="4em" color="grey-7" />
          <div class="text-h6 text-grey-8 q-mt-md">Código postal no encontrado</div>
          <div class="text-body1 text-grey-7 text-center q-mt-sm">
            No se encontró información de zona extendida para el código postal {{ codigoPostal }}.
            <br>
            Este código postal podría no existir o no pertenecer a una zona extendida.
          </div>
        </q-card-section>
        <q-card-actions align="center">
          <q-btn color="primary" label="Realizar nueva búsqueda" @click="limpiarBusqueda" />
        </q-card-actions>
      </q-card>
    </div>

    <!-- Historial de búsquedas recientes -->
    <div v-if="historialBusquedas.length > 0" class="q-mt-lg">
      <div class="text-subtitle1 text-weight-bold q-mb-sm">Búsquedas recientes</div>
      <q-list bordered separator>
        <q-item v-for="(item, index) in historialBusquedas.slice(0, 5)" :key="index" clickable
          @click="cargarBusquedaHistorial(item)">
          <q-item-section avatar>
            <q-icon name="history" color="grey" />
          </q-item-section>
          <q-item-section>
            <q-item-label>{{ item.codigo_postal }}</q-item-label>
            <q-item-label caption>
              <span v-if="item.existe" class="text-positive">
                <q-icon name="check_circle" size="xs" /> Zona extendida
              </span>
              <span v-else class="text-negative">
                <q-icon name="cancel" size="xs" /> No es zona extendida
              </span>
            </q-item-label>
          </q-item-section>
          <q-item-section side>
            <q-btn flat round dense icon="search" color="primary" />
          </q-item-section>
        </q-item>
      </q-list>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { api } from 'src/boot/axios';
import { Notify } from 'quasar';

// Variables reactivas
const codigoPostal = ref('');
const loading = ref(false);
const resultadoBusqueda = ref(null);
const historialBusquedas = ref([]);

// Función para buscar código postal
const buscarCodigoPostal = async () => {
  if (!codigoPostal.value || codigoPostal.value.length !== 5) {
    Notify.create({
      color: 'warning',
      message: 'Por favor, ingrese un código postal válido de 5 dígitos',
      icon: 'warning'
    });
    return;
  }

  loading.value = true;
  resultadoBusqueda.value = null;

  try {
    const response = await api.get(`buscarCodigoZonaExtendida?codigo=${codigoPostal.value}`);

    if (response.status === 200) {
      resultadoBusqueda.value = response.data;

      // Agregar al historial de búsquedas
      const nuevaBusqueda = {
        codigo_postal: codigoPostal.value,
        existe: response.data.existe,
        timestamp: new Date().toISOString()
      };

      // Evitar duplicados en el historial
      const existeEnHistorial = historialBusquedas.value.findIndex(
        item => item.codigo_postal === codigoPostal.value
      );

      if (existeEnHistorial >= 0) {
        historialBusquedas.value.splice(existeEnHistorial, 1);
      }

      historialBusquedas.value.unshift(nuevaBusqueda);

      // Limitar el historial a 10 elementos
      if (historialBusquedas.value.length > 10) {
        historialBusquedas.value = historialBusquedas.value.slice(0, 10);
      }

      // Guardar historial en localStorage
      localStorage.setItem('historialCodigosPostales', JSON.stringify(historialBusquedas.value));

      if (response.data.existe) {
        Notify.create({
          color: 'positive',
          message: 'Información de zona extendida encontrada',
          icon: 'check_circle'
        });
      } else {
        Notify.create({
          color: 'info',
          message: 'El código postal no pertenece a una zona extendida',
          icon: 'info'
        });
      }
    }
  } catch (error) {
    console.error('Error al buscar código postal:', error);
    Notify.create({
      color: 'negative',
      message: 'Error al buscar información del código postal',
      icon: 'error'
    });
  } finally {
    loading.value = false;
  }
};

// Función para limpiar la búsqueda
const limpiarBusqueda = () => {
  codigoPostal.value = '';
  resultadoBusqueda.value = null;
};

// Función para cargar una búsqueda del historial
const cargarBusquedaHistorial = (item) => {
  codigoPostal.value = item.codigo_postal;
  buscarCodigoPostal();
};

// Función para imprimir información
const imprimirInformacion = () => {
  if (!resultadoBusqueda.value || !resultadoBusqueda.value.existe) return;

  const printContent = `
    <html>
      <head>
        <title>Información de Zona Extendida - CP ${resultadoBusqueda.value.data.codigo_postal}</title>
        <style>
          body { font-family: Arial, sans-serif; padding: 20px; }
          h1 { color: #1976D2; font-size: 24px; margin-bottom: 10px; }
          h2 { font-size: 18px; margin-top: 0; color: #555; }
          .info-box { border: 1px solid #ddd; padding: 15px; margin: 20px 0; border-radius: 5px; }
          .label { font-weight: bold; color: #666; }
          .value { font-size: 18px; margin: 5px 0 15px 0; }
          .footer { margin-top: 30px; font-size: 12px; color: #999; text-align: center; }
        </style>
      </head>
      <body>
        <h1>Información de Zona Extendida</h1>
        <h2>Código Postal: ${resultadoBusqueda.value.data.codigo_postal}</h2>

        <div class="info-box">
          <div class="label">Horas estimadas de llegada:</div>
          <div class="value">${resultadoBusqueda.value.data.horas_estimada_de_llegada} horas</div>

          <div class="label">Cargos adicionales:</div>
          <div class="value">$${parseFloat(resultadoBusqueda.value.data.cargos_adicionales).toFixed(2)} MXN</div>
        </div>

        <div class="info-box">
          <p><strong>Nota importante:</strong> Este código postal pertenece a una zona extendida, lo que implica tiempos de entrega más largos y cargos adicionales. Asegúrese de informar al cliente sobre estos detalles antes de confirmar el envío.</p>
        </div>

        <div class="footer">
          Documento generado el ${new Date().toLocaleString()}
        </div>
      </body>
    </html>
  `;

  const printWindow = window.open('', '_blank');
  printWindow.document.write(printContent);
  printWindow.document.close();
  printWindow.focus();

  // Imprimir después de que el contenido se haya cargado
  printWindow.onload = function () {
    printWindow.print();
    printWindow.close();
  };
};

// Cargar historial de búsquedas al montar el componente
onMounted(() => {
  const savedHistorial = localStorage.getItem('historialCodigosPostales');
  if (savedHistorial) {
    try {
      historialBusquedas.value = JSON.parse(savedHistorial);
    } catch (e) {
      console.error('Error al cargar historial de búsquedas:', e);
      localStorage.removeItem('historialCodigosPostales');
    }
  }
});
</script>

<style lang="scss" scoped>
.search-card,
.result-card,
.not-found-card {
  border-radius: 8px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);

  &:hover {
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
  }
}

.result-card {
  overflow: hidden;

  .q-card__section:first-child {
    position: relative;

    &:after {
      content: '';
      position: absolute;
      bottom: -10px;
      right: -10px;
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }
  }
}

.not-found-card {
  padding: 20px 0;
  text-align: center;
}

@media (max-width: 599px) {

  .search-card,
  .result-card {
    border-radius: 0;
  }
}
</style>
