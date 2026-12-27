import path from 'node:path'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'
import { tanstackRouter } from '@tanstack/router-plugin/vite'

export default defineConfig({
  plugins: [react(), tailwindcss(), tanstackRouter()],
  resolve: {
    alias: {
      '@aipt/shared': path.resolve(import.meta.dirname, '../../packages/shared/src'),
      '@aipt/crm': path.resolve(import.meta.dirname, '../../packages/crm/src'),
      '@aipt/erp': path.resolve(import.meta.dirname, '../../packages/erp/src'),
    },
  },
  server: {
    port: 5174,
    proxy: {
      '/api': {
        target: 'http://localhost:8000',
        changeOrigin: false,
      },
    },
  },
})
