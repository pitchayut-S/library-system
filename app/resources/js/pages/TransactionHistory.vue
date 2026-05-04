<template>
  <div class="container-fluid pb-5">
    <div class="mb-4 mt-2 d-flex justify-content-between align-items-center">
      <div>
        <h2 class="fw-bold mb-1">📝 ประวัติการทำรายการ</h2>
        <p class="text-muted mb-0">ดูประวัติการยืมและคืนหนังสือทั้งหมดย้อนหลัง</p>
      </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
      <div class="card-body">
        <input
          v-model="keyword"
          class="form-control bg-light border-0 py-2"
          placeholder="ค้นหาจากชื่อหนังสือ หรือชื่อผู้ยืม..."
        />
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
      
      <div class="card-body p-0 table-scrollable">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="ps-4 py-3" style="width: 80px">ลำดับ</th>
              <th class="py-3">ชื่อหนังสือ</th>
              <th class="py-3">ผู้ยืม</th>
              <th class="py-3">วันที่ยืม</th>
              <th class="py-3">วันที่คืน</th>
              <th class="py-3">สถานะ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(log, index) in paginatedHistory" :key="log.id">
              <td class="ps-4 fw-medium text-muted">
                {{ (currentPage - 1) * perPage + index + 1 }}
              </td>

              <td class="fw-bold text-dark">{{ log.book?.title || "ไม่ระบุชื่อหนังสือ" }}</td>
              <td>{{ log.borrower_name }}</td>
              <td>{{ log.borrow_date }}</td>
              <td>{{ log.return_date || "-" }}</td>
              <td>
                <span
                  v-if="log.return_date"
                  class="badge bg-secondary px-3 py-2 rounded-pill"
                >
                  คืนแล้ว
                </span>
                <span v-else class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                  กำลังยืม
                </span>
              </td>
            </tr>

            <tr v-if="paginatedHistory.length === 0">
              <td colspan="6" class="text-center text-muted py-5">
                <div class="fs-1 mb-2">📭</div>
                ไม่พบประวัติการทำรายการ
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
            <option value="15">15</option>
            <option value="20">20</option>
            <option value="50">50</option>
          </select>
          <span>รายการ</span>
        </div>

        <div class="d-flex gap-2">
          <button
            class="btn btn-outline-primary btn-sm px-3 fw-bold rounded-3"
            :disabled="currentPage === 1"
            @click="currentPage--"
          >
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

          <button
            class="btn btn-outline-primary btn-sm px-3 fw-bold rounded-3"
            :disabled="currentPage === totalPages || totalPages === 0"
            @click="currentPage++"
          >
            ถัดไป
          </button>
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
      history: [],
      keyword: "", // สำหรับค้นหา
      currentPage: 1, // หน้าปัจจุบัน
      perPage: 20, // ค่าเริ่มต้นแสดง 20 รายการต่อหน้า
    };
  },
  computed: {
    // 1. กรองข้อมูลตามคำค้นหา
    filteredHistory() {
      if (!this.keyword) return this.history;

      const lowerKeyword = this.keyword.toLowerCase();
      return this.history.filter((log) => {
        const title = log.book?.title ? log.book.title.toLowerCase() : "";
        const borrower = log.borrower_name ? log.borrower_name.toLowerCase() : "";

        return title.includes(lowerKeyword) || borrower.includes(lowerKeyword);
      });
    },
    // 2. คำนวณจำนวนหน้าทั้งหมด
    totalPages() {
      return Math.ceil(this.filteredHistory.length / this.perPage);
    },
    // 3. ตัดข้อมูลมาแสดงเฉพาะหน้าปัจจุบัน
    paginatedHistory() {
      const start = (this.currentPage - 1) * this.perPage;
      const end = start + this.perPage;
      return this.filteredHistory.slice(start, end);
    },
  },
  watch: {
    // ถ้ามีการพิมพ์ค้นหา ให้รีเซ็ตกลับไปหน้า 1 เสมอ
    keyword() {
      this.currentPage = 1;
    },
  },
  methods: {
    async loadHistory() {
      try {
        // API ควรจะเรียงจากล่าสุดมาเก่าสุด (ORDER BY id DESC) มาจาก Backend แล้ว
        this.history = await api.get("/borrow-records/all").then((r) => r.data);
      } catch (error) {
        console.error("Failed to load history:", error);
      }
    },
  },
  mounted() {
    this.loadHistory();
  },
};
</script>

<style scoped>
/* 1. กำหนดความสูงของกล่องและให้มีแถบเลื่อน (Scrollbar) */
.table-scrollable {
  max-height: 60vh;
  overflow-y: auto;
}

/* 2. ล็อคหัวตาราง (Header) ให้อยู่กับที่เวลาเลื่อนลง */
.table-scrollable thead th {
  position: sticky;
  top: 0;
  z-index: 10;
  background-color: #212529; /* สี table-dark ของ Bootstrap */
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* ปรับแต่ง Scrollbar ให้ดูสวยงาม (ตัวเลือกเสริม) */
.table-scrollable::-webkit-scrollbar {
  width: 8px;
}
.table-scrollable::-webkit-scrollbar-track {
  background: #f1f1f1;
}
.table-scrollable::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
.table-scrollable::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>