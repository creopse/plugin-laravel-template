import { useCoreBridge } from '@creopse/bridge/react'
import { useEffect, useState } from 'react'

import { notesOf } from '../notes'

const Dashboard = () => {
  const {
    api,
    i18n: { t },
  } = useCoreBridge()
  const [count, setCount] = useState<number>()

  useEffect(() => {
    notesOf(api)
      .all()
      .then((notes) => setCount(notes.length))
      .catch(() => {})
  }, [api])

  return count === undefined ? null : (
    <p className="m-0">{t('count', { count })}</p>
  )
}

export default Dashboard
