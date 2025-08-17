import './bootstrap'

import { createInertiaApp } from '@inertiajs/vue3'
import { InertiaApp, InertiaAppProps } from '@inertiajs/vue3/types/app'
import { createApp, DefineComponent, h, Plugin } from 'vue'
import { ZiggyVue } from 'ziggy-js'

createInertiaApp({
  resolve: (name: string): DefineComponent | Promise<DefineComponent> => {
    const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue', {
      eager: true,
    })
    return pages[`./pages/${name}.vue`]
  },
  setup({ el, App, props, plugin }: { el: Element; app: InertiaApp; props: InertiaAppProps; plugin: Plugin }): void {
    const app = createApp({ render: () => h(App, props) })
    app.use(plugin).use(ZiggyVue)
    app.mount(el)
  },
}).then()
