<template>
  <div class="container-fluid py-4 px-lg-5 pb-5">
    <button
      class="btn btn-light text-primary fw-bold mb-4 shadow-sm rounded-pill px-4"
      @click="$router.go(-1)"
    >
      &larr; กลับไปหน้าก่อนหน้า
    </button>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5" v-if="book">
      <div class="row g-0">
        <div
          class="col-md-4 col-lg-3 bg-light d-flex justify-content-center align-items-center p-4 border-end"
        >
          <img
            v-if="book.image_url"
            :src="book.image_url"
            alt="ปกหนังสือ"
            class="img-fluid rounded-3 shadow"
            style="max-height: 350px; object-fit: cover"
          />
          <div v-else class="text-center opacity-25">
            <div class="fs-1 mb-2">📖</div>
            <p class="mb-0">ไม่มีรูปภาพ</p>
          </div>
        </div>

        <div class="col-md-8 col-lg-9 p-4 p-lg-5 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-primary px-3 py-2 rounded-pill mb-2">{{
              book.category || "ทั่วไป"
            }}</span>
            <span
              :class="book.stock > 0 ? 'text-success' : 'text-danger'"
              class="fw-bold bg-light px-3 py-1 rounded-pill"
            >
              {{
                book.stock > 0 ? "🟢 พร้อมยืม (" + book.stock + " เล่ม)" : "🔴 หมดสต็อก"
              }}
            </span>
          </div>

          <h1 class="fw-bold text-dark mb-1">{{ book.title }}</h1>
          <h5 class="text-muted mb-4">ผู้แต่ง: {{ book.author || "ไม่ระบุ" }}</h5>

          <h6 class="fw-bold text-dark mt-2">เรื่องย่อ (Synopsis)</h6>
          <p class="text-secondary lh-lg mb-4" style="text-align: justify">
            {{ book.synopsis || "ยังไม่มีข้อมูลเรื่องย่อสำหรับหนังสือเล่มนี้" }}
          </p>

          <div class="mt-auto pt-4 border-top">
            <button
              class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm"
              :disabled="book.stock <= 0"
              @click="openBorrowModal"
            >
              📖 ทำรายการยืมหนังสือเล่มนี้
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-5 text-muted">
      <div class="spinner-border text-primary mb-3" role="status"></div>
      <h5>กำลังโหลดข้อมูลหนังสือ...</h5>
    </div>

    <div class="mt-5 pt-4 border-top" v-if="relatedBooks.length > 0">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <h4 class="fw-bold text-dark mb-0">📚 หนังสือที่เกี่ยวข้อง (หมวดหมู่เดียวกัน)</h4>
        <router-link
          :to="{ path: '/explore', query: { category: book?.category } }"
          class="text-decoration-none fw-bold text-primary"
        >
          ดูหมวดหมู่นี้ทั้งหมด &rarr;
        </router-link>
      </div>

      <div class="row g-4">
        <div
          v-for="related in relatedBooks"
          :key="related.id"
          class="col-xl-2 col-lg-3 col-md-4 col-sm-6"
        >
          <div
            class="card border-0 shadow-sm rounded-4 h-100 book-card overflow-hidden"
            @click="goToDetail(related.id)"
          >
            <div
              class="bg-light d-flex justify-content-center align-items-center position-relative"
              style="height: 180px; border-bottom: 1px solid #f1f5f9"
            >
              <img
                v-if="related.image_url"
                :src="related.image_url"
                alt="ปกหนังสือ"
                class="w-100 h-100"
                style="object-fit: cover"
              />
              <span v-else class="fs-1 opacity-25">📖</span>
              <span
                v-if="related.stock <= 0"
                class="badge bg-danger position-absolute top-0 end-0 m-2 px-2 py-1 rounded-pill shadow-sm"
                >หมด</span
              >
            </div>

            <div class="card-body p-3 text-center">
              <h6 class="fw-bold text-dark mb-1 text-truncate" :title="related.title">
                {{ related.title }}
              </h6>
              <small class="text-muted text-truncate d-block">{{
                related.author || "-"
              }}</small>
            </div>
          </div>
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
            <span class="fw-bold fs-5 text-dark">{{ book.title }}</span>
            <span class="badge bg-success px-3 py-2 rounded-pill"
              >คงเหลือ {{ book.stock }} เล่ม</span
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
    <div v-if="showLoginAlert" class="overlay">
      <div
        class="modal-box position-relative p-4 border-0 text-center"
        style="width: 400px"
      >
        <div class="mb-3 mt-2">
          <div
            class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto"
            style="width: 70px; height: 70px"
          >
            <span class="fs-1">🔒</span>
          </div>
        </div>

        <h4 class="fw-bold text-dark mb-2">ต้องเข้าสู่ระบบ</h4>
        <p class="text-muted mb-4">กรุณาเข้าสู่ระบบก่อนทำรายการยืมหนังสือนี้นะครับ</p>

        <div class="d-flex justify-content-center gap-3 mb-2">
          <button
            class="btn btn-light fw-bold px-4 rounded-pill text-muted"
            @click="showLoginAlert = false"
          >
            ยกเลิก
          </button>
          <button
            class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm"
            @click="goToLogin"
          >
            ไปหน้าเข้าสู่ระบบ 🚀
          </button>
        </div>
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
      book: null,
      relatedBooks: [],
      showLoginAlert: false,
      // ตัวแปรสำหรับ Modal ยืมหนังสือ
      borrowModal: false,
      loading: false,
      success: false,
      form: {
        first_name: "",
        last_name: "",
        borrow_date: "",
        return_date: "",
      },
    };
  },
  methods: {
    async loadBookDetail(id) {
      this.book = null;
      try {
        const allBooks = await api.get("/books").then((r) => r.data);
        this.book = allBooks.find((b) => b.id == id);

        if (this.book) {
          this.relatedBooks = allBooks
            .filter((b) => b.category === this.book.category && b.id !== this.book.id)
            .slice(0, 6);
        }
      } catch (error) {
        console.error("Failed to load book details", error);
      }
    },
    goToDetail(id) {
      this.$router.push(`/book/${id}`);
    },

    openBorrowModal() {
      const token = localStorage.getItem("token");
      if (!token) {
        // 🟢 เปลี่ยนจาก alert() เป็นการเปิด Popup แทน
        this.showLoginAlert = true;
        return;
      }
      this.borrowModal = true;
    },

    // 🟢 เพิ่มฟังก์ชันนี้เพื่อพาผู้ใช้ไปหน้า Login
    goToLogin() {
      this.$router.push("/login");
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
        alert("กรอกข้อมูลให้ครบถ้วน");
        return;
      }
      try {
        this.loading = true;
        await api.post("/borrow", {
          book_id: this.book.id,
          borrower_name: this.form.first_name + " " + this.form.last_name,
          borrow_date: this.form.borrow_date,
          due_date: this.form.return_date,
        });

        this.borrowModal = false;
        this.success = true;

        // โหลดข้อมูลหนังสือใหม่เพื่ออัปเดตยอดสต็อก
        await this.loadBookDetail(this.book.id);

        setTimeout(() => {
          this.success = false;
          this.resetForm();
        }, 2000);

        window.dispatchEvent(new Event("dashboard-updated"));
      } catch (err) {
        alert("การยืมล้มเหลว กรุณาลองใหม่อีกครั้ง");
      } finally {
        this.loading = false;
      }
    },
  },
  mounted() {
    this.loadBookDetail(this.$route.params.id);
  },
  watch: {
    "$route.params.id"(newId) {
      if (newId) {
        this.loadBookDetail(newId);
        window.scrollTo({ top: 0, behavior: "smooth" });
      }
    },
    // 🟢 กระตุ้นปฏิทิน Flatpickr เมื่อ Modal เปิด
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
};
</script>

<style scoped>
.book-card {
  transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
  cursor: pointer;
}
.book-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

/* 🟢 CSS สำหรับ Overlay & Modals (ดึงมาจากหน้า Borrow) */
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
