import { cleanup, fireEvent, render, screen } from '@testing-library/react'
import { afterEach, expect, it } from 'vitest'

import Dashboard from '../components/Dashboard'
import Notes from '../pages/Notes'
import { installPanel } from './panel'

afterEach(cleanup)

it('lists the notes, adds one and deletes one', async () => {
  installPanel([{ id: 1, text: 'First' }])
  render(<Notes />)
  await screen.findByText('First')

  fireEvent.change(screen.getByRole('textbox'), { target: { value: 'Second' } })
  fireEvent.click(screen.getByRole('button', { name: 'Add' }))
  await screen.findByText('Second')
  expect(screen.getAllByRole('listitem')).toHaveLength(2)

  fireEvent.click(screen.getAllByRole('button', { name: 'Delete' })[1])
  await expect.poll(() => screen.queryByText('First')).toBeNull()
  expect(screen.queryByText('Second')).not.toBeNull()
})

it('says so when the server refuses', async () => {
  installPanel([]).mockResolvedValue({ success: false } as any)
  render(<Notes />)

  expect((await screen.findByRole('alert')).textContent).toContain('Try again')
})

it('counts them in the dashboard', async () => {
  installPanel([{ id: 1, text: 'First' }])
  render(<Dashboard />)

  await screen.findByText('1 note(s)')
})
