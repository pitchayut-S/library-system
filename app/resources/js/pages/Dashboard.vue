<template>
  <div class="container-fluid pb-5">
    <div class="mb-4 mt-2">
      <h2 class="fw-bold mb-1">📊 แดชบอร์ด</h2>
      <p class="text-muted mb-0">ภาพรวมและสถิติของห้องสมุด</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card bg-primary text-white p-4 shadow-sm border-0 rounded-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="mb-1 opacity-75 fw-medium">หนังสือทั้งหมด</h6>
              <h2 class="mb-0 fw-bold">{{ stats.total_books || 0 }}</h2>
            </div>
            <div class="fs-1 opacity-50">📚</div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card bg-success text-white p-4 shadow-sm border-0 rounded-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="mb-1 opacity-75 fw-medium">สต็อกทั้งหมด</h6>
              <h2 class="mb-0 fw-bold">{{ stats.total_stock || 0 }}</h2>
            </div>
            <div class="fs-1 opacity-50">📦</div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card bg-warning text-dark p-4 shadow-sm border-0 rounded-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="mb-1 opacity-75 fw-medium">กำลังถูกยืม</h6>
              <h2 class="mb-0 fw-bold">{{ stats.borrowed || 0 }}</h2>
            </div>
            <div class="fs-1 opacity-50">🔄</div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card bg-danger text-white p-4 shadow-sm border-0 rounded-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="mb-1 opacity-75 fw-medium">เลยกำหนดคืน</h6>
              <h2 class="mb-0 fw-bold">{{ overdue }}</h2>
            </div>
            <div class="fs-1 opacity-50">⚠️</div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 h-100">
          <div class="p-4 pb-3">
            <h5 class="fw-bold mb-0">📚 สต็อกหนังสือปัจจุบัน</h5>
          </div>

          <div class="card-body p-0 table-scrollable">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th class="ps-4 py-3">ชื่อหนังสือ</th>
                  <th class="py-3">คงเหลือ</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="book in paginatedBooks" :key="book.id">
                  <td class="ps-4 fw-medium text-dark">{{ book.title }}</td>
                  <td>
                    <span class="badge bg-light text-dark border px-2 py-1">
                      {{ book.stock }} เล่ม
                    </span>
                  </td>
                </tr>
                <tr v-if="paginatedBooks.length === 0">
                  <td colspan="2" class="text-center text-muted py-4">
                    ไม่มีข้อมูลหนังสือ
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3" v-if="totalPages > 0">
            <div class="d-flex align-items-center gap-2 text-muted small fw-medium">
              <span>แสดง</span>
              <select v-model.number="perPage" class="form-select form-select-sm border-secondary-subtle" style="width: 75px;" @change="currentPage = 1">
                <option value="10">10</option>
                <option value="12">12</option>
                <option value="20">20</option>
                <option value="50">50</option>
              </select>
              <span>รายการ</span>
            </div>

            <div class="d-flex gap-2">
              <button class="btn btn-outline-primary btn-sm px-3 fw-bold rounded-3" :disabled="currentPage === 1" @click="currentPage--">
                ก่อนหน้า
              </button>
              
              <div class="d-flex gap-1">
                <button
                  v-for="page in totalPages"
                  :key="page"
                  class="btn btn-sm px-3 fw-bold rounded-3"
                  :class="currentPage === page ? 'btn-primary' : 'btn-outline-primary'"
                  @click="currentPage = page"
                >
                  {{ page }}
                </button>
              </div>

              <button class="btn btn-outline-primary btn-sm px-3 fw-bold rounded-3" :disabled="currentPage === totalPages || totalPages === 0" @click="currentPage++">
                ถัดไป
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-4">🔔 การยืมล่าสุด</h5>

            <div class="d-flex flex-column gap-3">
              <div
                v-for="item in notifications"
                :key="item.id"
                class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg-light transition"
              >
                <div
                  class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mt-1"
                  style="width: 40px; height: 40px"
                >
                  📖
                </div>
                <div>
                  <div class="fw-bold text-dark">{{ item.borrower_name }}</div>
                  <small class="text-muted d-block"
                    >ยืมรหัสหนังสือ
                    <span class="fw-medium text-primary">#{{ item.book_id }}</span></small
                  >
                </div>
              </div>

              <div v-if="notifications.length === 0" class="text-center text-muted my-4">
                ไม่มีกิจกรรมการยืมล่าสุด
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from "../services/api";

export default {
  data() {
    return {
      stats: {},
      books: [],
      notifications: [],
      overdue: 0,

      currentPage: 1,
      perPage: 12,
    };
  },

  computed: {
    totalPages() {
      return Math.ceil(this.books.length / this.perPage);
    },

    paginatedBooks() {
      const start = (this.currentPage - 1) * this.perPage;
      const end = start + this.perPage;
      return this.books.slice(start, end);
    },
  },

  methods: {
    async loadDashboard() {
      this.stats = await api.get("/dashboard").then((r) => r.data);
      this.books = await api.get("/books").then((r) => r.data);
      this.notifications = await api.get("/notifications").then((r) => r.data);

      const records = await api.get("/borrow-records").then((r) => r.data);
      this.overdue = records.filter((x) => x.is_overdue).length;
    },

    refreshDashboard() {
      this.loadDashboard();
    },
  },

  mounted() {
    this.loadDashboard();
    window.addEventListener("dashboard-updated", this.refreshDashboard);
  },

  beforeUnmount() {
    window.removeEventListener("dashboard-updated", this.refreshDashboard);
  },
};
</script>

<style scoped>
/* 1. กำหนดความสูงและให้เลื่อนได้ในกล่องตาราง */
.table-scrollable {
  max-height: 50vh;
  overflow-y: auto;
}

/* 2. ล็อคหัวตารางให้อยู่กับที่ */
.table-scrollable thead th {
  position: sticky;
  top: 0;
  z-index: 10;
  background-color: #212529; /* สีเดียวกับ table-dark */
}

/* Hover effect สำหรับแจ้งเตือนการยืม */
.hover-bg-light:hover {
  background-color: #f8f9fa;
}
.transition {
  transition: all 0.2s ease-in-out;
}
</style>