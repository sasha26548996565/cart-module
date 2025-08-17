import axios, { AxiosRequestConfig } from 'axios'

window.axios = axios

window.axios.interceptors.request.use((config: AxiosRequestConfig): AxiosRequestConfig => {
  config.headers['X-Requested-With'] = 'XMLHttpRequest'

  return config
})
