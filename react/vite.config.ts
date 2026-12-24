import { defineConfig } from 'vite'
import { CreopseReactPlugin } from '@creopse/bridge/vite'
import UnoCSS from 'unocss/vite'
import React from '@vitejs/plugin-react'

export default defineConfig({
  // The pages and blocks to build are those of plugin.json
  plugins: [React(), CreopseReactPlugin(), UnoCSS()],
})
