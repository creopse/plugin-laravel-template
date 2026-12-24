import { flushPromises, mount } from '@vue/test-utils'
import { expect, it } from 'vitest'

import Dashboard from '../components/Dashboard.vue'
import Notes from '../pages/Notes.vue'
import { installPanel } from './panel'

it('lists the notes, adds one and deletes one', async () => {
  installPanel([{ id: 1, text: 'First' }])
  const page = mount(Notes)
  await flushPromises()
  expect(page.text()).toContain('First')

  await page.find('input').setValue('Second')
  await page.find('form').trigger('submit')
  await flushPromises()
  expect(page.findAll('li')).toHaveLength(2)

  await page.findAll('li button')[1].trigger('click')
  await flushPromises()
  expect(page.find('ul').text()).toContain('Second')
  expect(page.text()).not.toContain('First')
})

it('says so when the server refuses', async () => {
  installPanel([]).mockResolvedValue({ success: false } as any)
  const page = mount(Notes)
  await flushPromises()

  expect(page.text()).toContain('Try again')
})

it('counts them in the dashboard', async () => {
  installPanel([{ id: 1, text: 'First' }])
  const block = mount(Dashboard)
  await flushPromises()

  expect(block.text()).toBe('1 note(s)')
})
