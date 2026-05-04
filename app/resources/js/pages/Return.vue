<template>
  <div class="container-fluid pb-5">
    <div class="mb-3 mt-2">
      <h2 class="fw-bold">🔄 คืนหนังสือ</h2>
      <p class="text-muted mb-0">หนังสือที่กำลังถูกยืมและรอการส่งคืน</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card bg-primary text-white p-3 shadow-sm border-0 rounded-4">
          <h6>กำลังยืมทั้งหมด</h6>
          <h2 class="mb-0">{{ records.length }}</h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-danger text-white p-3 shadow-sm border-0 rounded-4">
          <h6>เลยกำหนดคืน</h6>
          <h2 class="mb-0">{{ overdueCount }}</h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-success text-white p-3 shadow-sm border-0 rounded-4">
          <h6>ใกล้ถึงกำหนด</h6>
          <h2 class="mb-0">{{ dueSoonCount }}</h2>
        </div>
      </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
      <div class="card-body">
        <input
          v-model="keyword"
          class="form-control bg-light border-0 py-2"
          placeholder="ค้นหาชื่อผู้ยืม หรือชื่อหนังสือ..."
        />
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
      
      <div class="card-body p-0 table-scrollable">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="ps-4 py-3">ชื่อหนังสือ</th>
              <th class="py-3">ผู้ยืม</th>
              <th class="py-3">วันที่ยืม</th>
              <th class="py-3">กำหนดคืน</th>
              <th class="py-3">สถานะ</th>
              <th class="text-center py-3 pe-4">จัดการ</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in paginatedRecords" :key="item.id">
              <td class="ps-4 fw-bold text-dark">{{ item.book?.title }}</td>
              <td>{{ item.borrower_name }}</td>
              <td>{{ item.borrow_date }}</td>
              <td>{{ item.due_date }}</td>
              <td>
                <span
                  v-if="item.is_overdue"
                  class="badge bg-danger px-3 py-2 rounded-pill"
                >
                  เลยกำหนด
                </span>
                <span
                  v-else-if="item.days_left <= 3"
                  class="badge bg-warning text-dark px-3 py-2 rounded-pill"
                >
                  เหลือ {{ item.days_left }} วัน
                </span>
                <span v-else class="badge bg-success px-3 py-2 rounded-pill">
                  เหลือ {{ item.days_left }} วัน
                </span>
              </td>
              <td class="text-center pe-4">
                <button
                  class="btn btn-success btn-sm px-4 fw-bold rounded-3"
                  @click="openReturn(item)"
                >
                  คืนหนังสือ
                </button>
              </td>
            </tr>

            <tr v-if="paginatedRecords.length === 0">
              <td colspan="6" class="text-center text-muted py-5">
                <div class="fs-1 mb-2">📭</div>
                ไม่พบข้อมูลการยืม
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

    <div v-if="returnModal" class="overlay">
      <div class="modal-box position-relative p-4 border-0">
        <button
          type="button"
          class="btn-close position-absolute top-0 end-0 m-4"
          @click="closeModal"
        ></button>

        <div class="d-flex align-items-center gap-3 mb-4 mt-2">
          <div
            class="bg-primary text-white rounded d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px"
          >
            <span class="fs-5">🔄</span>
          </div>
          <div>
            <h5 class="fw-bold mb-0 text-dark">ทำรายการคืนหนังสือ</h5>
            <small class="text-muted">ยืนยันการทำรายการคืนหนังสือ</small>
          </div>
        </div>

        <div class="bg-light p-4 rounded-4 mb-4 text-center">
          <div class="mb-3">
            <h6 class="fw-bold text-secondary mb-1 small">ชื่อหนังสือ</h6>
            <div class="fw-bold text-dark fs-5">
              {{ selectedReturn.book?.title || "-" }}
            </div>
          </div>
          <div>
            <h6 class="fw-bold text-secondary mb-1 small">ผู้ยืม</h6>
            <div class="fw-bold text-dark fs-5">
              {{ selectedReturn.borrower_name || "-" }}
            </div>
          </div>
          <hr class="text-muted opacity-25 my-3" />
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">สถานะ</span>
            <span
              v-if="selectedReturn.is_overdue"
              class="badge bg-danger px-3 py-2 rounded-pill"
              >เลยกำหนด</span
            >
            <span v-else class="badge bg-success px-3 py-2 rounded-pill">ปกติ</span>
          </div>
        </div>

        <div class="d-flex justify-content-center gap-3">
          <button
            class="btn text-dark fw-bold text-decoration-none"
            @click="closeModal"
            :disabled="loading"
          >
            ยกเลิก
          </button>
          <button
            class="btn btn-success px-4 fw-bold rounded-3"
            :disabled="loading"
            @click="confirmReturn"
          >
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            ยืนยันการคืน
          </button>
        </div>
      </div>
    </div>

    <div v-if="success" class="overlay">
      <div class="success-box">
        <div class="check">✔</div>
        <h4 class="fw-bold text-dark">คืนหนังสือสำเร็จ!</h4>
        <p class="text-muted mb-0">บันทึกการคืนหนังสือเรียบร้อยแล้ว</p>
      </div>
    </div>
  </div>
</template>

<script>
import api from "../services/api";

export default {
  data() {
    return {
      records: [],
      keyword: "",
      currentPage: 1,
      perPage: 15,
      returnModal: false,
      loading: false,
      success: false,
      selectedReturn: {},
    };
  },
  computed: {
    filteredRecords() {
      return this.records.filter((item) => {
        const text =
          (item.borrower_name || "").toLowerCase() +
          (item.book?.title || "").toLowerCase();
        return text.includes(this.keyword.toLowerCase());
      });
    },
    overdueCount() {
      return this.records.filter((r) => r.is_overdue).length;
    },
    dueSoonCount() {
      return this.records.filter((r) => !r.is_overdue && r.days_left <= 3).length;
    },
    totalPages() {
      return Math.ceil(this.filteredRecords.length / this.perPage);
    },
    paginatedRecords() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredRecords.slice(start, start + this.perPage);
    },
  },
  watch: {
    keyword() {
      this.currentPage = 1;
    },
  },
  methods: {
    async loadRecords() {
      try {
        this.records = await api.get("/borrow-records").then((r) => r.data);
      } catch (error) {
        console.error("Failed to load records", error);
      }
    },
    openReturn(item) {
      this.selectedReturn = item;
      this.returnModal = true;
    },
    closeModal() {
      this.returnModal = false;
      this.selectedReturn = {};
    },
    async confirmReturn() {
      try {
        this.loading = true;
        await api.post("/return/" + this.selectedReturn.id);
        this.returnModal = false;
        this.success = true;
        setTimeout(() => {
          this.success = false;
          this.selectedReturn = {};
        }, 2000);
        await this.loadRecords();
        window.dispatchEvent(new Event("dashboard-updated"));
      } catch (error) {
        alert("การคืนหนังสือล้มเหลว");
      } finally {
        this.loading = false;
      }
    },
  },
  mounted() {
    this.loadRecords();
  },
};
</script>

<style scoped>
/* 1. กำหนดความสูงและให้เลื่อนได้ในกล่องตาราง */
.table-scrollable {
  max-height: 55vh;
  overflow-y: auto;
}

/* 2. ล็อคหัวตารางให้อยู่กับที่ */
.table-scrollable thead th {
  position: sticky;
  top: 0;
  z-index: 10;
  background-color: #212529;
}

/* Overlay & Modals */
.overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(6px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}
.modal-box {
  background: white;
  border-radius: 24px;
  width: 450px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
  animation: zoomIn 0.25s ease;
}
.success-box {
  background: white;
  padding: 40px;
  border-radius: 24px;
  text-align: center;
  width: 320px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
  animation: zoomIn 0.25s ease;
}
.check {
  font-size: 50px;
  color: #16a34a;
  margin-bottom: 10px;
}
@keyframes zoomIn {
  from {
    transform: scale(0.8);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}
</style>