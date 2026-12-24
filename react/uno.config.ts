// uno.config.ts
import { defineConfig, presetAttributify, presetWind3 } from 'unocss'

export default defineConfig({
  presets: [
    presetWind3({
      /* options */
    }),
    presetAttributify({
      /* options */
    }),
  ],
  rules: [
    /* custom rules */
  ],
  shortcuts: {
    /* custom shortcuts */
  },
})
