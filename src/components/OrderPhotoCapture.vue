<template>
  <div class="photo-capture-container">
    <div class="text-subtitle1 q-mb-sm">Capturar foto para Orden #{{ orderId }}</div>

    <!-- Vista previa de la cámara -->
    <div class="camera-preview-container" v-if="isCameraActive">
      <video ref="videoElement" autoplay playsinline class="camera-preview"></video>
      <div class="camera-controls">
        <q-btn round color="white" text-color="primary" icon="photo_camera" size="lg" @click="capturePhoto" />
      </div>
    </div>

    <!-- Vista previa de la imagen capturada -->
    <div class="image-preview-container" v-else-if="capturedImage">
      <q-img :src="capturedImage" class="captured-image" />
      <div class="image-controls q-mt-sm">
        <q-btn color="negative" icon="delete" label="Descartar" @click="discardPhoto" class="q-mr-sm" />
        <q-btn color="primary" icon="send" label="Enviar" @click="uploadPhoto" :loading="uploading" />
      </div>
    </div>

    <!-- Opciones cuando no hay cámara activa ni imagen capturada -->
    <div v-else class="options-container">
      <div class="text-center q-mb-md">
        <q-icon name="add_a_photo" size="3rem" color="primary" />
        <div class="text-subtitle1 q-mt-sm">Seleccione una opción</div>
      </div>

      <div class="row q-col-gutter-md justify-center">
        <!-- Opción de cámara -->
        <div class="col-12 col-sm-6">
          <q-card clickable @click="startCamera" class="option-card" :class="{ 'disabled': !browserSupportsCamera }">
            <q-card-section class="text-center">
              <q-icon name="camera_alt" size="2rem" :color="browserSupportsCamera ? 'primary' : 'grey'" />
              <div class="text-subtitle2 q-mt-sm">Tomar foto</div>
              <div class="text-caption" v-if="!browserSupportsCamera">No disponible</div>
            </q-card-section>
          </q-card>
        </div>

        <!-- Opción de subir archivo -->
        <div class="col-12 col-sm-6">
          <q-card class="option-card">
            <q-card-section class="text-center">
              <q-icon name="upload_file" size="2rem" color="primary" />
              <div class="text-subtitle2 q-mt-sm">Subir imagen</div>

              <q-file v-model="selectedFile" label="Seleccionar" filled dense accept="image/*"
                @update:model-value="onFileSelected" class="q-mt-sm" hide-bottom-space>
                <template v-slot:prepend>
                  <q-icon name="attach_file" />
                </template>
              </q-file>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </div>

    <!-- Mensaje de estado -->
    <!-- <q-banner v-if="statusMessage" class="q-mt-md" :class="statusError ? 'bg-negative' : 'bg-positive'">
      <template v-slot:avatar>
        <q-icon :name="statusError ? 'error' : 'check_circle'" color="white" />
      </template>
      {{ statusMessage }}
    </q-banner> -->
    <q-btn label="cargar imagen" color="primary" @click="uploadPhoto()"></q-btn>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useQuasar } from 'quasar'
import { api } from 'boot/axios'

const props = defineProps({
  orderId: {
    type: String,
    required: true
  },
  id: {
    type: Number,
    required: true
  }
})

const emit = defineEmits(['photo-uploaded', 'photo-error'])

const $q = useQuasar()
const videoElement = ref(null)
const isCameraActive = ref(false)
const capturedImage = ref(null)
const stream = ref(null)
const uploading = ref(false)
const statusMessage = ref('')
const statusError = ref(false)
const browserSupportsCamera = ref(true)
const selectedFile = ref(null)

// Verificar soporte de cámara al montar el componente
onMounted(() => {
  checkBrowserSupport()
})

//const verPhotoComponent = inject('verPhotoComponent')

// Verificar si el navegador soporta la API de MediaDevices
const checkBrowserSupport = () => {
  if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    browserSupportsCamera.value = false
    return false
  }
  return true
}

// Manejar la selección de archivo
const onFileSelected = () => {
  if (!selectedFile.value) return

  const reader = new FileReader()
  reader.onload = (e) => {
    capturedImage.value = e.target.result
  }
  reader.readAsDataURL(selectedFile.value)
}

// Iniciar la cámara
const startCamera = async () => {
  // Limpiar mensajes anteriores
  statusMessage.value = ''
  statusError.value = false

  // Verificar soporte del navegador
  if (!checkBrowserSupport()) {
    statusMessage.value = 'Su navegador no soporta acceso a la cámara.'
    statusError.value = true
    return
  }

  try {
    // Intentar con cámara trasera primero
    const constraints = {
      video: {
        facingMode: 'environment',
        width: { ideal: 1280 },
        height: { ideal: 720 }
      }
    }

    stream.value = await navigator.mediaDevices.getUserMedia(constraints)
    videoElement.value.srcObject = stream.value
    isCameraActive.value = true
  } catch (error) {
    console.error('Error al acceder a la cámara trasera:', error)

    // Si falla, intentar con cualquier cámara disponible
    try {
      const simpleConstraints = { video: true }
      stream.value = await navigator.mediaDevices.getUserMedia(simpleConstraints)
      videoElement.value.srcObject = stream.value
      isCameraActive.value = true
    } catch (fallbackError) {
      console.error('Error al acceder a cualquier cámara:', fallbackError)

      // Mostrar mensaje de error específico según el tipo de error
      if (fallbackError.name === 'NotAllowedError') {
        statusMessage.value = 'Permisos de cámara denegados. Verifique la configuración de su navegador.'
      } else if (fallbackError.name === 'NotFoundError') {
        statusMessage.value = 'No se encontró ninguna cámara en su dispositivo.'
      } else {
        statusMessage.value = `No se pudo acceder a la cámara: ${fallbackError.message}`
      }

      statusError.value = true
    }
  }
}

// Detener la cámara
const stopCamera = () => {
  if (stream.value) {
    stream.value.getTracks().forEach(track => track.stop())
    stream.value = null
  }
  isCameraActive.value = false
}

// Capturar foto
const capturePhoto = () => {
  if (!isCameraActive.value) return

  const video = videoElement.value
  const canvas = document.createElement('canvas')
  canvas.width = video.videoWidth
  canvas.height = video.videoHeight

  const context = canvas.getContext('2d')
  context.drawImage(video, 0, 0, canvas.width, canvas.height)

  capturedImage.value = canvas.toDataURL('image/jpeg')
  stopCamera()
}

// Descartar foto y volver a la cámara
const discardPhoto = () => {
  capturedImage.value = null
  selectedFile.value = null
}

// Convertir base64 a Blob
const base64ToBlob = (base64) => {
  const parts = base64.split(';base64,')
  const contentType = parts[0].split(':')[1]
  const raw = window.atob(parts[1])
  const rawLength = raw.length
  const uInt8Array = new Uint8Array(rawLength)

  for (let i = 0; i < rawLength; ++i) {
    uInt8Array[i] = raw.charCodeAt(i)
  }

  return new Blob([uInt8Array], { type: contentType })
}

// const uploadTest = () => {
//   console.log('uploading')
//   console.log(capturedImage.value)
//   const imageBlob = base64ToBlob(capturedImage.value)
//   console.log(imageBlob)
// }

// Enviar foto a la API
const uploadPhoto = async () => {
  if (!capturedImage.value) return

  uploading.value = true
  statusMessage.value = ''

  try {
    // Convertir la imagen base64 a Blob
    const imageBlob = base64ToBlob(capturedImage.value)

    // Crear FormData para enviar la imagen
    const formData = new FormData()
    formData.append('imagen', imageBlob, `order_${props.orderId}.jpg`)
    formData.append('id', props.id);
    formData.append('orden', props.orderId);

    // Enviar a la API
    const response = await api.post('entregasPedidos', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })

    if (response.status === 200 || response.status === 201) {
      // Mostrar mensaje de éxito
      statusMessage.value = 'Foto enviada correctamente'
      statusError.value = false

      // Notificar al usuario
      $q.notify({
        color: 'positive',
        message: 'Foto enviada correctamente',
        icon: 'check_circle'
      })

      // Limpiar la imagen capturada
      capturedImage.value = null
      selectedFile.value = null
    }



  } catch (error) {
    console.error('Error al enviar la foto:', error)
    statusMessage.value = 'Error al enviar la foto. Intente nuevamente.'
    statusError.value = true

    // Emitir evento de error
    emit('photo-error', {
      orderId: props.orderId,
      error: error.message
    })

    // Notificar al usuario
    $q.notify({
      color: 'negative',
      message: 'Error al enviar la foto',
      icon: 'error'
    })
  } finally {
    uploading.value = false
  }
}

// Limpiar recursos al desmontar el componente
onBeforeUnmount(() => {
  stopCamera()
})
</script>

<style scoped>
.photo-capture-container {
  max-width: 500px;
  margin: 0 auto;
}

.camera-preview-container,
.image-preview-container {
  position: relative;
  width: 100%;
  height: 300px;
  border-radius: 8px;
  overflow: hidden;
  background-color: #000;
}

.camera-preview,
.captured-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.camera-controls {
  position: absolute;
  bottom: 20px;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
}

.options-container {
  width: 100%;
  padding: 20px;
  border-radius: 8px;
  background-color: #f5f5f5;
}

.option-card {
  transition: all 0.3s;
  cursor: pointer;
  height: 100%;
}

.option-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.option-card.disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
