import { defineRouter } from '#q-app/wrappers'
import { createRouter, createMemoryHistory, createWebHistory, createWebHashHistory } from 'vue-router'
import routes from './routes'

/*
 * If not building with SSR mode, you can
 * directly export the Router instantiation;
 *
 * The function below can be async too; either use
 * async/await or return a Promise which resolves
 * with the Router instance.
 */

export default defineRouter(function (/* { store, ssrContext } */) {
  const createHistory = process.env.SERVER
    ? createMemoryHistory
    : (process.env.VUE_ROUTER_MODE === 'history' ? createWebHistory : createWebHashHistory)

  const Router = createRouter({
    scrollBehavior: () => ({ left: 0, top: 0 }),
    routes,

    // Leave this as is and make changes in quasar.conf.js instead!
    // quasar.conf.js -> build -> vueRouterMode
    // quasar.conf.js -> build -> publicPath
    history: createHistory(process.env.VUE_ROUTER_BASE)
  })

  Router.beforeEach((to, from, next) => {
    // Verificar si la ruta requiere autenticación
    const requiresAuth = to.matched.some(record => record.meta.auth)

    // Obtener información de autenticación del almacenamiento
    const isAuthenticated = sessionStorage.getItem('autenticado') === "true"


    // Caso 1: Ruta requiere autenticación pero usuario no está autenticado
    if (requiresAuth && !isAuthenticated) {
      // Guardar la ruta a la que intentaba acceder para redirigir después del login
      next({
        path: '/',
        query: { redirect: to.fullPath }
      })
      return
    }

    // Caso 2: Ruta de login pero usuario ya está autenticado
    if (to.path === '/' && isAuthenticated) {
      next('/admin') // Redirigir al dashboard
      return
    }


    // En cualquier otro caso, permitir la navegación
    next()
  })

  return Router
})

