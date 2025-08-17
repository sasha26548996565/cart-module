import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'
import { resolve } from 'node:path'
import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'
import svgLoader from 'vite-svg-loader'

export default defineConfig({
  build: {
    minify: 'terser',
    cssMinify: 'lightningcss',
    terserOptions: {
      compress: {
        drop_console: true,
        unused: true,
        dead_code: true,
        toplevel: true,
        hoist_funs: true,
        hoist_props: true,
        join_vars: true,
        reduce_vars: true,
        pure_getters: true,
        arguments: true,
        passes: 5,
        reduce_funcs: true,
        module: true,
      },
      format: {
        comments: false,
      },
      mangle: {
        toplevel: true,
        module: true,
        keep_classnames: false,
        keep_fnames: false,
      },
    },
  },
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/ts/app.ts'],
      refresh: true,
    }),
    vue(),
    svgLoader(),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./resources/ts', import.meta.url)),
      'ziggy-js': resolve('vendor/tightenco/ziggy'),
    },
  },
})
