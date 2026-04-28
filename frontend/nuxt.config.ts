export default defineNuxtConfig({
  // дата совместимости nuxt
  compatibilityDate: '2026-04-28',

  // devtools для браузера
  devtools: {
    enabled: true,
  },

  // общий css файл
  css: ['~/assets/css/main.css'],

  runtimeConfig: {
    public: {
      // адрес backend api
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://127.0.0.1:8000/api',
    },
  },
})
