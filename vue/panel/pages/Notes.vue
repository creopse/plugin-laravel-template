<script setup lang="ts">
  import { PageLayout, useCoreBridge } from '@creopse/bridge/vue'
  import { NAlert, NButton, NCard, NInput } from 'naive-ui'

  import { type Note, notesOf } from '../notes'

  const {
    api,
    i18n: { t },
  } = useCoreBridge()
  const server = notesOf(api)

  const notes = ref<Note[]>([])
  const text = ref('')
  const failed = ref(false)

  const attempt = async (action: () => Promise<void>) => {
    failed.value = false
    try {
      await action()
    } catch {
      failed.value = true
    }
  }

  const add = () =>
    attempt(async () => {
      if (!text.value.trim()) return
      notes.value.unshift(await server.add(text.value))
      text.value = ''
    })

  const remove = (id: number) =>
    attempt(async () => {
      await server.remove(id)
      notes.value = notes.value.filter((note) => note.id !== id)
    })

  attempt(async () => {
    notes.value = await server.all()
  })
</script>

<template>
  <PageLayout :title="t('notes')">
    <n-card class="mt-5">
      <n-alert v-if="failed" type="error" class="mb-4">{{ t('failed') }}</n-alert>
      <form class="flex gap-2" @submit.prevent="add">
        <n-input
          v-model:value="text"
          :maxlength="255"
          :placeholder="t('newNote')"
          :input-props="{ 'aria-label': t('newNote') }" />
        <n-button type="primary" attr-type="submit">{{ t('add') }}</n-button>
      </form>
      <p v-if="!notes.length" class="mt-4 mb-0">{{ t('empty') }}</p>
      <ul v-else class="mt-4 mb-0 p-0 list-none">
        <li
          v-for="note in notes"
          :key="note.id"
          class="flex items-center justify-between gap-2 py-2">
          <span class="break-words min-w-0">{{ note.text }}</span>
          <n-button size="small" @click="remove(note.id)">
            {{ t('delete') }}
          </n-button>
        </li>
      </ul>
    </n-card>
  </PageLayout>
</template>
