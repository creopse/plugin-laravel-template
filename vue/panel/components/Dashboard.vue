<script setup lang="ts">
  import { useCoreBridge } from '@creopse/bridge/vue'

  import { notesOf } from '../notes'

  const {
    api,
    i18n: { t },
  } = useCoreBridge()

  const count = ref<number>()

  notesOf(api)
    .all()
    .then((notes) => (count.value = notes.length))
    .catch(() => {})
</script>

<template>
  <p v-if="count !== undefined" class="m-0">{{ t('count', { count }) }}</p>
</template>
