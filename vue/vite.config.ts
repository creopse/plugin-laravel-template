import { defineConfig } from 'vite'
import { CreopseVuePlugin } from '@creopse/bridge/vite'
import UnoCSS from 'unocss/vite'
import Vue from '@vitejs/plugin-vue'

export default defineConfig({
  // The pages and blocks to build are those of plugin.json
  plugins: [Vue(), CreopseVuePlugin(), UnoCSS()],
})
