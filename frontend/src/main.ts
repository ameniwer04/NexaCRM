// ─── Vue Core ─────────────────────────────
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import './style.css'

// ─── Axios Config ─────────────────────────
import axios from 'axios'

axios.defaults.baseURL = 'http://192.168.153.128:8000/api'
axios.defaults.headers.common['Content-Type'] = 'application/json'
axios.defaults.headers.common['Accept'] = 'application/json'

axios.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

axios.interceptors.response.use(
  response => response,
  error => {
    if (error.response?.status === 401) {
      localStorage.clear()
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

// ─── App Init ─────────────────────────────
const app = createApp(App)
app.use(createPinia())
app.use(router)
app.mount('#app')