import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './components/App.vue'
import Home from './components/Home.vue'
import Store from './components/Store.vue' // ← 追加
import All from './components/All.vue' // ← 追加

// Vue Routerのルート設定
const routes = [
  { path: '/', component: Home },
  { path: '/store', component: Store }, // ← 追加
  { path: '/all', component: All }, // ← 追加

]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Vueアプリの作成とマウント
const app = createApp(App)
app.use(router)
app.mount('#app')
