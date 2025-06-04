import { boot } from 'quasar/wrappers'
import { Notify } from 'quasar'

// Configuración global de Notify
Notify.setDefaults({
  position: 'top',
  timeout: 3000,
  textColor: 'white'
})

export default boot(({ app }) => {
  // Crear un plugin de notificaciones global
  app.config.globalProperties.$notify = (message, options = {}) => {
    const {
      color = 'primary',
      icon = 'info',
      position = 'top',
      timeout = 3000,
      actions = []
    } = options

    return Notify.create({
      message,
      color,
      position,
      icon,
      timeout,
      actions
    })
  }

  // Agregar métodos de conveniencia
  app.config.globalProperties.$notifySuccess = (message, options = {}) => {
    return app.config.globalProperties.$notify(message, {
      color: 'positive',
      icon: 'check_circle',
      ...options
    })
  }

  app.config.globalProperties.$notifyError = (message, options = {}) => {
    return app.config.globalProperties.$notify(message, {
      color: 'negative',
      icon: 'error',
      ...options
    })
  }

  app.config.globalProperties.$notifyWarning = (message, options = {}) => {
    return app.config.globalProperties.$notify(message, {
      color: 'warning',
      icon: 'warning',
      ...options
    })
  }

  app.config.globalProperties.$notifyInfo = (message, options = {}) => {
    return app.config.globalProperties.$notify(message, {
      color: 'info',
      icon: 'info',
      ...options
    })
  }
})

// Exportar funciones para usar con la Composition API
export const useNotifications = () => {
  const notify = (message, options = {}) => {
    const {
      color = 'primary',
      icon = 'info',
      position = 'top',
      timeout = 3000,
      actions = []
    } = options

    return Notify.create({
      message,
      color,
      position,
      icon,
      timeout,
      actions
    })
  }

  return {
    notify,
    notifySuccess: (message, options = {}) => notify(message, { color: 'positive', icon: 'check_circle', ...options }),
    notifyError: (message, options = {}) => notify(message, { color: 'negative', icon: 'error', ...options }),
    notifyWarning: (message, options = {}) => notify(message, { color: 'warning', icon: 'warning', ...options }),
    notifyInfo: (message, options = {}) => notify(message, { color: 'info', icon: 'info', ...options })
  }
}


