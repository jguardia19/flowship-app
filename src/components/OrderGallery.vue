<template>
  <div class="order-gallery">
    <div v-if="images.length > 0" class="row q-col-gutter-sm">
      <div v-for="(image, index) in images" :key="index" class="col-6 col-sm-4">
        <q-img :src="image.url_image" class="gallery-image cursor-pointer" @click="openImageViewer(index)"
          spinner-color="primary" spinner-size="42px" />
      </div>
    </div>
    <div v-else class="text-center q-pa-md">
      <q-icon name="photo_library" size="3rem" color="grey-5" />
      <div class="text-grey-7 q-mt-sm">No hay imágenes disponibles</div>
    </div>

    <!-- Visor de imágenes a pantalla completa -->
    <q-dialog v-model="imageViewerOpen" full-width full-height>
      <q-card class="image-viewer-card">
        <q-bar class="bg-primary text-white">
          <div>Imagen {{ currentImageIndex + 1 }} de {{ images.length }}</div>
          <q-space />
          <q-btn dense flat icon="close" @click="imageViewerOpen = false" />
        </q-bar>
        <q-card-section class="q-pa-none column flex-center full-height">
          <q-carousel v-model="currentImageIndex" animated swipeable infinite :autoplay="false" arrows
            control-color="primary" class="full-width full-height">
            <q-carousel-slide v-for="(image, index) in images" :key="index" :name="index" class="column flex-center">
              <img :src="image.url_image" class="full-image" />
            </q-carousel-slide>
          </q-carousel>
        </q-card-section>
      </q-card>
    </q-dialog>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { api } from 'boot/axios';

const props = defineProps({
  orderId: {
    type: String,
    required: true
  }
});

// Cargar imágenes al montar el componente
onMounted(() => {
  loadImages();
});

const images = ref([]);
const loading = ref(false);
const imageViewerOpen = ref(false);
const currentImageIndex = ref(0);

// Cargar imágenes de la orden
const loadImages = async () => {
  if (!props.orderId) return;

  loading.value = true;
  try {
    const response = await api.get(`/entregasImagenes?id=${props.orderId}`);
    if (response.status === 200 || response.status === 201) {
      images.value = response.data || [];
    }
  } catch (error) {
    console.error('Error al cargar imágenes:', error);
    images.value = [];
  } finally {
    loading.value = false;
  }
};

// Abrir el visor de imágenes
const openImageViewer = (index) => {
  currentImageIndex.value = index;
  imageViewerOpen.value = true;
};

// Cargar imágenes cuando cambie el orderId
watch(() => props.orderId, () => {
  loadImages();
});


</script>

<style lang="scss" scoped>
.order-gallery {
  width: 100%;
}

.gallery-image {
  border-radius: 8px;
  height: 120px;
  transition: transform 0.2s;

  &:hover {
    transform: scale(1.05);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
  }
}

.image-viewer-card {
  background: rgba(0, 0, 0, 0.9);
  width: 100%;
  height: 100%;
}

.full-image {
  max-width: 100%;
  max-height: 80vh;
  object-fit: contain;
}
</style>
