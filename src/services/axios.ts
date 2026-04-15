// src/axios.ts
import axios from "axios"

const apiClient = axios.create({
  baseURL: "http://192.168.180.129:8000/api",
  headers: {
    "Content-Type": "application/json",
    "Accept": "application/json",
  },
  timeout: 10000,
})

// Ajout automatique du Bearer Token
apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem("token")
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

export default apiClient