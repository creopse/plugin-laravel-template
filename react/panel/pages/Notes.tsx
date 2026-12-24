import { PageLayout, useCoreBridge } from '@creopse/bridge/react'
import { type FormEvent, useEffect, useState } from 'react'

import { type Note, notesOf } from '../notes'

const button =
  'px-4 py-2 rounded border-0 cursor-pointer bg-[#1e9cd7] text-white'

const Notes = () => {
  const {
    api,
    i18n: { t },
  } = useCoreBridge()

  const [notes, setNotes] = useState<Note[]>([])
  const [text, setText] = useState('')
  const [failed, setFailed] = useState(false)

  const attempt = async (action: () => Promise<void>) => {
    setFailed(false)
    try {
      await action()
    } catch {
      setFailed(true)
    }
  }

  const add = (event: FormEvent) => {
    event.preventDefault()
    if (!text.trim()) return

    attempt(async () => {
      const note = await notesOf(api).add(text)
      setNotes((all) => [note, ...all])
      setText('')
    })
  }

  const remove = (id: number) =>
    attempt(async () => {
      await notesOf(api).remove(id)
      setNotes((all) => all.filter((note) => note.id !== id))
    })

  useEffect(() => {
    notesOf(api)
      .all()
      .then(setNotes)
      .catch(() => setFailed(true))
  }, [api])

  return (
    <PageLayout title={t('notes')}>
      <div className="mt-5 p-5 rounded bg-white text-gray-800 dark:bg-[#0c1828] dark:text-gray-100">
        {failed && (
          <p role="alert" className="mt-0 text-red-700 dark:text-red-300">
            {t('failed')}
          </p>
        )}
        <form className="flex gap-2" onSubmit={add}>
          <input
            className="flex-1 min-w-0 px-3 py-2 rounded border border-solid border-gray-300 bg-white text-gray-800 dark:border-gray-600 dark:bg-transparent dark:text-gray-100"
            value={text}
            maxLength={255}
            placeholder={t('newNote')}
            aria-label={t('newNote')}
            onChange={(event) => setText(event.target.value)}
          />
          <button type="submit" className={button}>
            {t('add')}
          </button>
        </form>
        {!notes.length ? (
          <p className="mt-4 mb-0">{t('empty')}</p>
        ) : (
          <ul className="mt-4 mb-0 p-0 list-none">
            {notes.map(({ id, text }) => (
              <li
                key={id}
                className="flex items-center justify-between gap-2 py-2">
                <span className="break-words min-w-0">{text}</span>
                <button
                  type="button"
                  className={button}
                  onClick={() => remove(id)}>
                  {t('delete')}
                </button>
              </li>
            ))}
          </ul>
        )}
      </div>
    </PageLayout>
  )
}

export default Notes
