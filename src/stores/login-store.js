import { defineStore } from 'pinia'
import { api } from 'boot/axios'
import { Notify } from 'quasar'

export const useLoginStore = defineStore('login', {
  state: () => ({
    user: null,
    rol: null,
    user_id: null,
    token: null,
    loading: false
  }),
  persist: true,
  getters: {
    isAuthenticated: (state) => !!state.token
  },

  actions: {
    async login(router, username, password) {
      this.loading = true
      try {
        const response = await api.post('auth', { username, password })
        if (response.status === 200 || response.status === 201) {
          console.log(response.data)
          Notify.create({
            icon: 'check_circle',
            message: 'Inicio de sesión exitoso',
            color: 'positive',
            position: 'top',
            timeout: 3000
          })
          this.user = response.data.data.username
          this.token = response.data.data.token
          this.rol = response.data.data.rol
          this.user_id = response.data.data.id
          localStorage.setItem('auth_token', this.token)
          sessionStorage.setItem('autenticado', true)

          router.replace('/admin')
        }
      } catch (error) {
        Notify.create({
          icon: 'error',
          message: 'Error al iniciar sesión. Verifique sus credenciales.',
          color: 'negative',
          position: 'top',
          timeout: 3000
        })
        console.error('Login error:', error)
      }finally {
        this.loading = false
      }
    },

    logout(router) {
      this.user = null
      this.token = null
      this.rol = null
      this.user_id = null
      localStorage.removeItem('auth_token')
      sessionStorage.removeItem('autenticado')
      router.replace('/')
    }
  }
})

