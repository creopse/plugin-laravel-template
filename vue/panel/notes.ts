import type { Api } from '@creopse/utils/types'

export interface Note {
  id: number
  text: string
}

const url = '/vendor-name/plugin-name/notes'

/** The requests of the plugin, with the session of the panel */
export const notesOf = (api: Api) => {
  const ask = async <T>(payload: Parameters<Api['request']>[0]): Promise<T> => {
    const { success, result, error } = await api.request(payload)
    if (!success) throw error
    return result?.data as T
  }

  return {
    all: () => ask<Note[]>({ url }),
    add: (text: string) => ask<Note>({ url, method: 'post', data: { text } }),
    remove: (id: number) => ask<void>({ url: `${url}/${id}`, method: 'delete' }),
  }
}
