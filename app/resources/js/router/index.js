import { createRouter, createWebHistory } from 'vue-router'

import Login from '../pages/Login.vue'
import Register from '../pages/Register.vue'
import Dashboard from '../pages/Dashboard.vue'
import Return from '../pages/Return.vue'
import MainLayout from '../layouts/MainLayout.vue'
import ManageBooks from '../pages/ManageBooks.vue'
import ManageMembers from '../pages/ManageMembers.vue'
import TransactionHistory from '../pages/TransactionHistory.vue'
import LibraryRoom from '../pages/LibraryRoom.vue' 
import ExploreBooks from '../pages/ExploreBooks.vue' 
import BookDetail from '../pages/BookDetail.vue' 
import AccountSettings from '../pages/AccountSettings.vue'; 

const routes = [
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  {
    path: '/',
    component: MainLayout,
    children: [
      { path: '', component: LibraryRoom },
      { path: 'dashboard', component: Dashboard },
      { path: 'return', component: Return },
      { path: 'manage-books', component: ManageBooks },
      { path: 'members', component: ManageMembers },
      { path: 'history', component: TransactionHistory },
      { path: 'explore', component: ExploreBooks },
      { path: 'book/:id', component: BookDetail },
      { path: 'settings', component: AccountSettings },
    ]
  }
]

// 1. สร้างตัวแปร router ขึ้นมาก่อน
const router = createRouter({
  history: createWebHistory(),
  routes
})

// 2. ค่อยเรียกใช้ beforeEach เพื่อดักจับการล็อกอิน
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token');
  
  // ระบุ Path ที่ "บุคคลทั่วไป" สามารถเข้าดูได้โดยไม่ต้องล็อกอิน
  const publicPages = ['/', '/login', '/register', '/explore'];
  
  // เช็คว่าหน้าปัจจุบัน เป็นหน้า Detail หนังสือหรือไม่ (เช่น /book/1)
  const isBookDetail = to.path.startsWith('/book/');

  const authRequired = !publicPages.includes(to.path) && !isBookDetail;

  // 🟢 2. ถ้าหน้านี้ต้องการการล็อกอิน แต่ไม่มี Token ให้เด้งไปหน้า Login
  if (authRequired && !token) {
    return next('/login'); // เปลี่ยนเป็น /login
  }

  // 🟢 3. ถ้าล็อกอินแล้ว (มี Token) แต่พยายามเข้าหน้า Login หรือ Register ให้เด้งกลับไปหน้าแรก
  if (token && (to.path === '/login' || to.path === '/register')) {
    return next('/login');
  }

  next(); // ให้ผ่านไปได้
});

// 3. Export ออกไปใช้งาน
export default router;