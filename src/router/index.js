import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    name: 'shop',
    alias: '/shop',
    component: () => import('../views/ShopView.vue')
  },
  {
    path: '/about',
    name: 'about',
    component: () => import(/* webpackChunkName: "about" */ '../views/AboutView.vue')
  },
  {
   path: '/ln',
    name: 'login',

    component: () => import(/* webpackChunkName: "about" */ '../views/login.vue')
  },
  {
    path: '/ey',
    name: 'employee',
    meta: { requiresAuth: true },
    component: () => import(/* webpackChunkName: "about" */ '../views/employees.vue')
  },
  {
    path: '/pro',
    name: 'Products',
    alias: '/Pro',
    meta: { requiresAuth: true },
    component: () => import(/* webpackChunkName: "about" */ '../views/Products.vue')
  },





]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

router.beforeEach((to) => {
  const isLoggedIn = localStorage.getItem('adminLogin') === 'true'

  if (to.meta.requiresAuth && !isLoggedIn) {
    return {
      name: 'login',
      query: { redirect: to.fullPath }
    }
  }

  if (to.name === 'login' && isLoggedIn) {
    return { name: 'Products' }
  }
})

export default router
