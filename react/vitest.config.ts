import { defineConfig, mergeConfig } from 'vitest/config'

import viteConfig from './vite.config'

export default mergeConfig(
  viteConfig,
  defineConfig({
    test: {
      environment: 'jsdom',
      include: ['panel/tests/**/*.test.{ts,tsx}'],
      // The components of the bridge import their styles
      server: { deps: { inline: [/@creopse\/bridge/] } },
    },
  })
)
