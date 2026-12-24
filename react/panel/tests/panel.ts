import { vi } from 'vitest'
import { createStore } from 'zustand'

import en from '../texts/en.json'

/** Puts in the page what the admin panel gives to the plugins, with these notes on the server */
export const installPanel = (notes: { id: number; text: string }[]) => {
  const request = vi.fn(async ({ url, method, data }) => {
    if (method === 'post') notes.unshift({ id: 99, ...data })
    if (method === 'delete')
      notes = notes.filter(({ id }) => !url.endsWith(`/${id}`))

    return {
      success: true,
      result: { data: method === 'post' ? notes[0] : [...notes] },
    }
  })

  window.__creopse__ = {
    sharedData: {},
    api: { request },
    router: {},
    helpers: {},
    stores: {
      auth: createStore(() => ({})),
      server: createStore(() => ({})),
      ui: createStore(() => ({})),
    },
    i18n: {
      t: (key: string, params: Record<string, unknown> = {}) =>
        (en as Record<string, string>)[key].replace(/{(\w+)}/g, (_, name) =>
          String(params[name])
        ),
    },
  } as any

  return request
}
