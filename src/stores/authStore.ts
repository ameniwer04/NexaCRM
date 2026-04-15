import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'


axios.defaults.baseURL = 'http://192.168.180.129:8000/api'

interface User {
  id: number
  name: string
  email: string
  first_name: string
  last_name: string
  position: 'admin' | 'staff' | 'client'
  role: 'admin' | 'staff' | 'client'
  roles?: string[]
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref<string | null>(localStorage.getItem('token'))
  const isLoading = ref(false)
  const isAuthenticated = computed(() => !!token.value && !!user.value)

  const setAuth = (newToken: string, newUser: User) => {
    token.value = newToken
    user.value = newUser
    localStorage.setItem('token', newToken)
    localStorage.setItem('user', JSON.stringify(newUser))
    axios.defaults.headers.common['Authorization'] = `Bearer ${newToken}`
  }

  const clearAuth = () => {
    token.value = null
    user.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    delete axios.defaults.headers.common['Authorization']
  }

  const login = async (email: string, password: string) => {
    isLoading.value = true
    try {
      const response = await axios.post('/auth/login', { email, password })
      const { access_token, user: userData } = response.data

      const mappedUser: User = {
        ...userData,
        role: userData.position,
        roles: userData.roles ?? [
          'role_projects', 'role_tasks', 'role_leads',
          'role_tickets', 'role_clients', 'role_invoices',
          'role_estimates', 'role_expenses', 'role_payments',
          'role_contracts', 'role_proposals', 'role_knowledge',
          'role_messages', 'role_reports'
        ]
      }

      setAuth(access_token, mappedUser)
      return { success: true, user: mappedUser }
    } catch (error: any) {
      return {
        success: false,
        error: error.response?.data?.message || 'Email ou mot de passe incorrect'
      }
    } finally {
      isLoading.value = false
    }
  }

  const logout = async () => {
    try {
      // await axios.post('/auth/logout')
    } finally {
      clearAuth()
    }
  }

  const checkAuth = () => {
  // ✅ kan 3andek token ama user null — reload ykhassrou
  const savedUser = localStorage.getItem('user')
  const savedToken = localStorage.getItem('token')

  if (savedToken && savedUser) {
    token.value = savedToken
    user.value = JSON.parse(savedUser)
    axios.defaults.headers.common['Authorization'] = `Bearer ${savedToken}`
  }
  }

  return { user, token, isLoading, isAuthenticated, login, logout, checkAuth }
})