<template>
  <div class="container-fluid pb-5">
    <div class="mb-4 mt-2">
      <h2 class="fw-bold mb-1">📖 ยืมหนังสือ</h2>
      <p class="text-muted mb-0">ค้นหาและทำรายการยืมหนังสือ</p>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
      <div class="card-body">
        <input
          v-model="keyword"
          class="form-control bg-light border-0 py-2"
          placeholder="ค้นหาจากชื่อหนังสือ..."
        />
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
      
      <div class="card-body p-0 table-scrollable">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="ps-4 py-3">รหัส</th>
              <th class="py-3">ชื่อหนังสือ</th>
              <th class="py-3">คงเหลือ</th>
              <th class="py-3">สถานะ</th>
              <th class="text-center py-3 pe-4">จัดการ</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="book in paginatedBooks" :key="book.id">
              <td class="ps-4 fw-medium">{{ book.id }}</td>
              <td class="fw-bold text-dark">{{ book.title }}</td>
              <td>{{ book.stock }}</td>

              <td>
                <span
                  v-if="book.stock > 0"
                  class="badge bg-success px-3 py-2 rounded-pill"
                >
                  พร้อมยืม
                </span>
                <span v-else class="badge bg-danger px-3 py-2 rounded-pill">
                  หมดสต็อก
                </span>
              </td>

              <td class="text-center pe-4">
                <button
                  class="btn btn-primary btn-sm px-4 fw-bold rounded-3"
                  :disabled="book.stock <= 0"
                  @click="openBorrow(book)"
                >
                  ยืม
                </button>
              </td>
            </tr>

            <tr v-if="paginatedBooks.length === 0">
              <td colspan="5" class="text-center text-muted py-5">
                <div class="fs-1 mb-2">📭</div>
                ไม่พบข้อมูลหนังสือ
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

    <div v-if="borrowModal" class="overlay">
      <div class="modal-box position-relative p-4 border-0">
        <button
          type="button"
          class="btn-close position-absolute top-0 end-0 m-4"
          @click="closeModal"
          aria-label="Close"
        ></button>

        <div class="d-flex align-items-center gap-3 mb-4 mt-2">
          <div
            class="bg-primary text-white rounded d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px"
          >
            <span class="fs-5">📖</span>
          </div>
          <div>
            <h5 class="fw-bold mb-0 text-dark">ทำรายการยืม</h5>
            <small class="text-muted">กรอกข้อมูลผู้ยืมและวันที่ให้ครบถ้วน</small>
          </div>
        </div>

        <div class="bg-light p-3 rounded-4 mb-4">
          <label class="form-label text-muted small fw-bold mb-1">หนังสือที่เลือก</label>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5 text-dark">{{ selectedBook.title }}</span>
            <span class="badge bg-success px-3 py-2 rounded-pill"
              >คงเหลือ {{ selectedBook.stock }} เล่ม</span
            >
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold mb-1">ชื่อจริง</label>
          <input
            v-model="form.first_name"
            class="form-control bg-light border-0 py-2"
            placeholder="กรอกชื่อจริง"
          />
        </div>

        <div class="mb-4">
          <label class="form-label text-muted small fw-bold mb-1">นามสกุล</label>
          <input
            v-model="form.last_name"
            class="form-control bg-light border-0 py-2"
            placeholder="กรอกนามสกุล"
          />
        </div>

        <div class="row mb-5">
          <div class="col-6">
            <label class="form-label text-muted small fw-bold mb-1">วันที่ยืม</label>
            <div class="position-relative">
              <input
                type="text"
                ref="borrowDateInput"
                v-model="form.borrow_date"
                class="form-control bg-white py-2"
                placeholder="วว/ดด/ปปปป"
              />
            </div>
          </div>
          <div class="col-6">
            <label class="form-label text-muted small fw-bold mb-1">กำหนดคืน</label>
            <div class="position-relative">
              <input
                type="text"
                ref="returnDateInput"
                v-model="form.return_date"
                class="form-control bg-white py-2"
                placeholder="วว/ดด/ปปปป"
              />
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end align-items-center gap-3">
          <button class="btn text-dark text-decoration-none fw-bold" @click="closeModal">
            ยกเลิก
          </button>

          <button
            class="btn btn-primary px-4 fw-bold rounded-3"
            :disabled="loading"
            @click="submitBorrow"
          >
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            ยืนยันการยืม
          </button>
        </div>
      </div>
    </div>

    <div v-if="success" class="overlay">
      <div class="success-box">
        <div class="check">✔</div>
        <h4 class="fw-bold text-dark">ยืมสำเร็จ!</h4>
        <p class="text-muted mb-0">บันทึกรายการยืมหนังสือเรียบร้อยแล้ว</p>
      </div>
    </div>
  </div>
</template>

<script>
import api from "../services/api";
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

export default {
  data() {
    return {
      books: [],
      keyword: "",
      currentPage: 1,
      perPage: 12, // ค่าเริ่มต้น
      borrowModal: false,
      loading: false,
      success: false,
      selectedBook: {},
      form: {
        first_name: "",
        last_name: "",
        borrow_date: "",
        return_date: "",
      },
    };
  },
  computed: {
    filteredBooks() {
      return this.books.filter((book) =>
        book.title.toLowerCase().includes(this.keyword.toLowerCase())
      );
    },
    totalPages() {
      return Math.ceil(this.filteredBooks.length / this.perPage);
    },
    paginatedBooks() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredBooks.slice(start, start + this.perPage);
    },
  },
  watch: {
    keyword() {
      this.currentPage = 1;
    },
    borrowModal(newVal) {
      if (newVal) {
        this.$nextTick(() => {
          flatpickr(this.$refs.borrowDateInput, {
            altInput: true,
            altFormat: "d/m/Y",
            dateFormat: "Y-m-d",
            onChange: (selectedDates, dateStr) => {
              this.form.borrow_date = dateStr;
            },
          });
          flatpickr(this.$refs.returnDateInput, {
            altInput: true,
            altFormat: "d/m/Y",
            dateFormat: "Y-m-d",
            onChange: (selectedDates, dateStr) => {
              this.form.return_date = dateStr;
            },
          });
        });
      }
    },
  },
  methods: {
    async loadBooks() {
      try {
        this.books = await api.get("/books").then((r) => r.data);
      } catch (error) {
        console.error(error);
      }
    },
    openBorrow(book) {
      this.selectedBook = book;
      this.borrowModal = true;
    },
    closeModal() {
      this.borrowModal = false;
      this.resetForm();
    },
    resetForm() {
      this.form = { first_name: "", last_name: "", borrow_date: "", return_date: "" };
    },
    async submitBorrow() {
      if (
        !this.form.first_name ||
        !this.form.last_name ||
        !this.form.borrow_date ||
        !this.form.return_date
      ) {
        alert("กรอกข้อมูลให้ครบ");
        return;
      }
      try {
        this.loading = true;
        await api.post("/borrow", {
          book_id: this.selectedBook.id,
          borrower_name: this.form.first_name + " " + this.form.last_name,
          borrow_date: this.form.borrow_date,
          due_date: this.form.return_date,
        });
        this.borrowModal = false;
        this.success = true;
        setTimeout(() => {
          this.success = false;
          this.resetForm();
        }, 2000);
        await this.loadBooks();
        window.dispatchEvent(new Event("dashboard-updated"));
      } catch (err) {
        alert("การยืมล้มเหลว");
      } finally {
        this.loading = false;
      }
    },
  },
  mounted() {
    this.loadBooks();
  },
};
</script>

<style scoped>
/* 1. กำหนดความสูงตาราง */
.table-scrollable {
  max-height: 55vh;
  overflow-y: auto;
}

/* 2. ล็อคหัวตาราง */
.table-scrollable thead th {
  position: sticky;
  top: 0;
  z-index: 10;
  background-color: #212529;
}

/* ลบ CSS ของ .pagination-container และ .pagination-wrapper ออกทั้งหมดตามที่คุณต้องการครับ */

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
  width: 500px;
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