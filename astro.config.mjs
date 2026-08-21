// @ts-check
import { defineConfig } from 'astro/config'
import tailwind from '@tailwindcss/vite'

export default defineConfig({
  vite: {
    plugins: [tailwind()],
  },
  head: '<link rel="preconnect" href="https://fonts.bunny.net">',
  sitemap: {
    // Generated from the page graph at build time. Update hrefs if routes change.
    exclude: ['**/404/**'],
  },
})
