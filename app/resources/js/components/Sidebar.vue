<template>
  <div class="sidebar d-flex flex-column">
    <!-- Logo -->
    <div class="brand">
      <h4 class="mb-0">📚 Library</h4>
      <small>Management System</small>
    </div>

    <!-- Menu -->
    <nav class="menu-list mt-4">
      <router-link to="/dashboard" class="menu-item">
        📊 <span>แดชบอร์ด</span>
      </router-link>

      <router-link to="/borrow" class="menu-item">
        📖 <span>Borrow Books</span>
      </router-link>

      <router-link to="/return" class="menu-item">
        🔄 <span>Return Books</span>
      </router-link>

      <router-link to="/manage-books" class="menu-item"> 
      📚 <span> Manage Books </span>
      </router-link>

      <!-- <router-link to="/members" class="menu-item"> 
       <span> ManageMember </span>
      </router-link> -->

      <router-link to="/history" class="menu-item"> 
       📝 <span> History </span>
      </router-link>
    </nav>

    <!-- Footer -->
    <div class="mt-auto pt-4 border-top border-secondary">
      <button class="btn btn-danger w-100" @click="logout">🔒 Logout</button>
    </div>
  </div>
</template>

<script>
export default {
  methods: {
    logout() {
      localStorage.removeItem("token");
      this.$router.push("/");
    },
  },
};
</script>

<style scoped>
.sidebar {
  width: 260px;
  height: 100vh;
  background: linear-gradient(180deg, #0f172a, #1e293b);
  color: white;
  padding: 24px;
  box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
}

/* Brand */
.brand h4 {
  font-weight: 700;
  letter-spacing: 0.5px;
}

.brand small {
  color: #94a3b8;
}

/* Menu */
.menu-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.menu-item {
  color: #e2e8f0;
  text-decoration: none;
  padding: 12px 14px;
  border-radius: 10px;
  transition: all 0.25s ease;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 10px;
}

.menu-item:hover {
  background: rgba(255, 255, 255, 0.08);
  color: white;
  /* transform: translateX(4px); */
}

/* Active Route */
.router-link-active {
  background: #2563eb;
  color: white !important;
  /* box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35); */
}

/* Logout */
button {
  border-radius: 10px;
  font-weight: 600;
}
</style>
