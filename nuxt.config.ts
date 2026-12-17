import tailwindcss from '@tailwindcss/vite'

export default defineNuxtConfig({
  compatibilityDate: '2026-10-09',

  devtools: {
    enabled: true,
  },

  css: [
    '~/assets/css/main.css',
    '~/assets/css/business-card.css',
  ],

  runtimeConfig: {
    public: {
      // Laravel backend URL. Override with NUXT_PUBLIC_API_BASE in production.
      apiBase: 'http://localhost:8000',
    },
  },

  vite: {
    plugins: [tailwindcss()],
  },

  nitro: {
    externals: {
      inline: [
        /[\\/]node_modules[\\/]nuxt[\\/]dist[\\/]/
      ],
    },
  },
})