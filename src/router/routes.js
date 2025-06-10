const routes = [
  {
    path: '/admin',
    component: () => import('layouts/MainLayout.vue'),
    children: [
      {
        path: '',
        name: 'dashboard',
        meta: { auth: true },
        component: () => import('pages/IndexPage.vue')
      },
      {
        path: 'entregas',
        name: 'entregas',
        meta: {
          auth: true,
          roles: ['Administrador', 'Supervisor']
        },
        component: () => import('pages/EntregasPage.vue')
      },
      {
        path: 'entregas-paqueteria',
        name: 'entregas-paqueteria',
        meta: {
          auth: true,
          roles: ['Administrador', 'Paqueteria', 'Supervisor']
        },
        component: () => import('pages/EntregasPaqueteria.vue')
      },
      {
        path: 'medidas-paqueteria',
        name: 'medidas-paqueteria',
        meta: {
          auth: true,
          roles: ['Administrador', 'Paqueteria', 'Supervisor']
        },
        component: () => import('pages/PaqueteriaRegistroPage.vue')
      },
      {
        path: 'entregas-vendedor',
        name: 'entregas-vendedor',
        meta: {
          auth: true,
          roles: ['Administrador', 'Vendedor', 'Supervisor']
        },
        component: () => import('pages/VendedorEntregasPage.vue')
      },
      { path: 'clientes',meta: { auth: true }, component: () => import('pages/ClientesPage.vue') },
      { path: 'configuracion', meta: { auth: true }, component: () => import('pages/ConfiguracionPage.vue') },
      {
        path: 'codigos-postales-extendidos',
        component: () => import('pages/CodigosPostalesExtendidosPage.vue'),
        meta: { requiresAuth: true }
      }
    ]
  },

  {
    path: '/',
    component: () => import('layouts/LoginLayout.vue'),
    children: [
      { path: '', component: () => import('pages/LoginPage.vue') },
      // { path: 'register', component: () => import('pages/RegisterPage.vue') },
      // { path: 'forgot-password', component: () => import('pages/ForgotPasswordPage.vue') }
    ]
  },

  // Always leave this as last one
  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/ErrorNotFound.vue')
  }
]

export default routes




