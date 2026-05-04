<template>
  <div class="d-flex flex-column min-vh-100 bg-light">
    <nav
      class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top"
      style="background: linear-gradient(90deg, #0f172a, #1e293b)"
    >
      <div class="container-fluid px-lg-5 px-3 py-2">
        <router-link
          to="/library"
          class="navbar-brand fw-bold d-flex align-items-center gap-2"
        >
          <span class="fs-2">📚</span>
          <div class="d-flex flex-column lh-1">
            <span class="fs-4">ห้องสมุด</span>
            <small class="text-white-50 fs-6 fw-normal mt-1">Library System</small>
          </div>
        </router-link>

        <button
          class="navbar-toggler border-0 shadow-none"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div
          class="collapse navbar-collapse justify-content-end mt-3 mt-lg-0"
          id="navbarNav"
        >
          <ul class="navbar-nav align-items-lg-center gap-2 fw-medium">
            <li class="nav-item">
              <router-link to="/" class="nav-link px-3 rounded-pill"
                >🏠 หน้าแรก</router-link
              >
            </li>
            <li class="nav-item">
              <router-link to="/explore" class="nav-link px-3 rounded-pill"
                >🔍 สำรวจหนังสือ</router-link
              >
            </li>

            <template v-if="isLoggedIn">
              <li class="nav-item">
                <router-link to="/dashboard" class="nav-link px-3 rounded-pill"
                  >📊 แดชบอร์ด</router-link
                >
              </li>
              <li class="nav-item">
                <router-link to="/return" class="nav-link px-3 rounded-pill"
                  >🔄 คืนหนังสือ</router-link
                >
              </li>
              <li class="nav-item">
                <router-link to="/manage-books" class="nav-link px-3 rounded-pill"
                  >📚 จัดการหนังสือ</router-link
                >
              </li>
              <li class="nav-item">
                <router-link to="/history" class="nav-link px-3 rounded-pill"
                  >📝 ประวัติทำรายการ</router-link
                >
              </li>
              <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0 position-relative">
                <a
                  class="nav-link dropdown-toggle btn btn-light text-dark rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2"
                  href="#"
                  @click.prevent="isDropdownOpen = !isDropdownOpen"
                >
                  <span class="fs-5">👤</span> บัญชีของฉัน
                </a>

                <ul
                  class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 position-absolute"
                  :class="{ show: isDropdownOpen }"
                  style="right: 0"
                >
                  <li>
                    <router-link
                      to="/settings"
                      class="dropdown-item py-2 fw-medium text-white d-flex align-items-center gap-2 hover-bg-light"
                      @click="isDropdownOpen = false"
                    >
                      <span class="fs-5">⚙️</span> จัดการบัญชี
                    </router-link>
                  </li>

                  <li><hr class="dropdown-divider opacity-25" /></li>

                  <li>
                    <button
                      class="dropdown-item py-2 fw-bold text-danger d-flex align-items-center gap-2 hover-bg-light"
                      @click="logout"
                    >
                      <span class="fs-5">🚪</span> ออกจากระบบ
                    </button>
                  </li>
                </ul>
              </li>
            </template>

            <template v-else>
              <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                <router-link
                  to="/login"
                  class="btn btn-success rounded-pill px-4 fw-bold shadow-sm"
                  >🔑 เข้าสู่ระบบ</router-link
                >
              </li>
            </template>
          </ul>
        </div>
      </div>
    </nav>

    <main class="flex-grow-1">
      <router-view></router-view>
    </main>
  </div>
</template>

<script>
export default {
  data() {
    return {
      isLoggedIn: false,
      isDropdownOpen: false, // เช็คสถานะการล็อกอิน
    };
  },
  methods: {
    checkLoginStatus() {
      // ตรวจสอบว่ามี token ในระบบหรือไม่
      this.isLoggedIn = !!localStorage.getItem("token");
    },
    logout() {
      localStorage.removeItem("token");
      this.isLoggedIn = false;
      this.$router.push("/"); // เด้งกลับหน้า Login
    },
  },
  mounted() {
    this.checkLoginStatus();
  },
  watch: {
    // อัปเดตสถานะล็อกอินอัตโนมัติเมื่อมีการเปลี่ยนหน้า
    $route() {
      this.checkLoginStatus();
    },
  },
};
</script>

<style scoped>
/* ไฮไลท์เมนูที่กำลังเลือกอยู่ */
.router-link-active {
  background-color: #2366f500 !important;
  color: white !important;
  box-shadow: 0 4px 10px rgba(37, 100, 235, 0);
}

.nav-link {
  color: #cbd5e1 !important;
  transition: all 0.2s ease-in-out;
}
.nav-link:hover {
  color: white !important;
  background-color: rgba(255, 255, 255, 0.1);
}

.footer-link:hover {
  color: #ffc107 !important;
  transition: 0.2s;
}

/* เพิ่มเอฟเฟกต์ตอนชี้เมนูใน Dropdown */
.hover-bg-light:hover {
  background-color: #696969 !important;
  border-radius: 8px;
  margin: 0 8px;
  width: calc(100% - 16px);
}
.dropdown-menu {
  min-width: 200px;
  background-color: #113a63;
}
</style>
