<template>
  <q-item clickable :to="props.link">
    <q-item-section v-if="props.icon" avatar class="q-item-section-icon">
      <q-icon :name="props.icon" class="q-item-section-icon-icon" />
    </q-item-section>

    <q-item-section>
      <q-item-label class="q-item-section-title">{{
        props.title
      }}</q-item-label>
      <q-item-label caption class="q-item-section-caption">{{
        props.caption
      }}</q-item-label>
    </q-item-section>
  </q-item>
</template>

<script setup>
const props = defineProps({
  title: {
    type: String,
    required: true,
  },

  caption: {
    type: String,
    default: "",
  },

  link: {
    type: String,
    default: "#",
  },

  icon: {
    type: String,
    default: "",
  },
});
</script>
<style scoped lang="scss">
.q-item-section {
  min-width: 40px;
  color: #ffffff;
}
.q-item-section-icon {
  color: #ffffff;
}
.q-item-section-icon-icon {
  color: #ffffff;
}
.q-item-section-title {
  color: #eeeeee;
}
.q-item-section-caption {
  color: #64748b;
}
</style>
