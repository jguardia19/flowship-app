const routes = [
  {
    path: '/admin',
    component: () => import('layouts/MainLayout.vue'),
    children: [
      { path: '', component: () => import('pages/IndexPage.vue') },
      { path: 'entregas', component: () => import('pages/EntregasPage.vue') },
      { path: 'entregas-paqueteria', component: () => import('pages/EntregasPaqueteria.vue') },
      { path: 'entregas-vendedor', component: () => import('pages/VendedorEntregasPage.vue') },
      { path: 'clientes', component: () => import('pages/ClientesPage.vue') },
      { path: 'configuracion', component: () => import('pages/ConfiguracionPage.vue') }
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


