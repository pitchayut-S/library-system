<template>
  <div class="container-fluid pb-5">
    <div class="mb-4 mt-2 d-flex justify-content-between align-items-center">
      <div>
        <h2 class="fw-bold mb-1">📚 จัดการหนังสือ</h2>
        <p class="text-muted mb-0">เพิ่ม, แก้ไข, หรือลบหนังสือในระบบห้องสมุด</p>
      </div>
      <button
        class="btn btn-primary px-4 fw-bold rounded-3 shadow-sm"
        @click="openAddModal"
      >
        + เพิ่มหนังสือใหม่
      </button>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
      <div class="card-body">
        <input
          v-model="keyword"
          class="form-control bg-light border-0 py-2"
          placeholder="ค้นหาชื่อหนังสือ..."
        />
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
      
      <div class="card-body p-0 table-scrollable">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="ps-4 py-3" style="width: 80px;">รหัส</th>
              <th class="py-3" style="width: 100px;">รูปปก</th>
              <th class="py-3">ชื่อหนังสือ</th>
              <th class="py-3">ผู้แต่ง</th>
              <th class="py-3">หมวดหมู่</th>
              <th class="py-3">คงเหลือ</th>
              <th class="text-center py-3 pe-4">จัดการ</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="book in paginatedBooks" :key="book.id">
              <td class="ps-4 fw-medium">{{ book.id }}</td>
              
              <td>
                <div class="bg-light rounded d-flex align-items-center justify-content-center overflow-hidden border" style="width: 50px; height: 70px;">
                  <img v-if="book.image_url" :src="book.image_url" alt="ปกหนังสือ" class="w-100 h-100" style="object-fit: cover;" />
                  <span v-else class="fs-4 opacity-50">📖</span>
                </div>
              </td>

              <td class="fw-bold text-dark">{{ book.title }}</td>
              <td>{{ book.author || "-" }}</td>
              <td>
                <span class="badge bg-secondary px-2 py-1">{{ book.category || "ทั่วไป" }}</span>
              </td>
              <td>
                <span :class="book.stock > 0 ? 'text-success fw-bold' : 'text-danger fw-bold'">
                  {{ book.stock }} เล่ม
                </span>
              </td>

              <td class="text-center pe-4">
                <div class="d-flex justify-content-center gap-2">
                  <button
                    class="btn btn-outline-primary btn-sm px-3 fw-medium rounded-3"
                    @click="openEditModal(book)"
                  >
                    แก้ไข
                  </button>
                  <button
                    class="btn btn-outline-danger btn-sm px-3 fw-medium rounded-3"
                    @click="deleteBook(book.id)"
                  >
                    ลบ
                  </button>
                </div>
              </td>
            </tr>

            <tr v-if="paginatedBooks.length === 0">
              <td colspan="7" class="text-center text-muted py-5">
                <div class="fs-1 mb-2">📭</div>
                ไม่พบข้อมูลหนังสือในระบบ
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

    <div v-if="bookModal" class="overlay">
      <div class="modal-box position-relative p-4 border-0">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" @click="closeModal"></button>
        
        <div class="d-flex align-items-center gap-3 mb-4 mt-2">
          <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px">
            <span class="fs-5">{{ isEditing ? "✏️" : "📗" }}</span>
          </div>
          <div>
            <h5 class="fw-bold mb-0 text-dark">
              {{ isEditing ? "แก้ไขข้อมูลหนังสือ" : "เพิ่มหนังสือใหม่" }}
            </h5>
            <small class="text-muted">{{ isEditing ? "อัปเดตรายละเอียดหนังสือ" : "กรอกข้อมูลหนังสือใหม่ลงในระบบ" }}</small>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold mb-1">รูปหน้าปก</label>
          <div class="d-flex align-items-end gap-3">
            <div class="bg-light rounded border d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 80px; height: 110px;">
              <img v-if="imagePreview" :src="imagePreview" alt="Preview" class="w-100 h-100" style="object-fit: cover;">
              <span v-else class="fs-2 opacity-50">🖼️</span>
            </div>
            <div class="flex-grow-1">
              <input type="file" class="form-control bg-light border-0 py-2" @change="onFileChange" accept="image/*" />
              <small class="text-muted mt-1 d-block">รองรับไฟล์ .jpg, .png (ขนาดไม่เกิน 2MB)</small>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold mb-1">ชื่อหนังสือ *</label>
          <input v-model="form.title" class="form-control bg-light border-0 py-2" placeholder="กรอกชื่อหนังสือ" />
        </div>
        
        <div class="mb-3">
          <label class="form-label text-muted small fw-bold mb-1">ผู้แต่ง</label>
          <input v-model="form.author" class="form-control bg-light border-0 py-2" placeholder="กรอกชื่อผู้แต่ง" />
        </div>

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold mb-1">หมวดหมู่</label>
          <select v-model="form.category" class="form-select bg-light border-0 py-2">
            <option value="" disabled>-- โปรดเลือกหมวดหมู่ --</option>
            <option v-for="cat in categoryList" :key="cat" :value="cat">
              {{ cat }}
            </option>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label text-muted small fw-bold mb-1">จำนวนคงเหลือ *</label>
          <input type="number" v-model="form.stock" class="form-control bg-light border-0 py-2" placeholder="0" min="0" />
        </div>

        <div class="d-flex justify-content-end align-items-center gap-3">
          <button class="btn text-dark text-decoration-none fw-bold" @click="closeModal">ยกเลิก</button>
          <button class="btn btn-primary px-4 fw-bold rounded-3" :disabled="loading" @click="submitBook">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ isEditing ? "บันทึกการแก้ไข" : "เพิ่มหนังสือ" }}
          </button>
        </div>
      </div>
    </div>

    <div v-if="success" class="overlay">
      <div class="success-box">
        <div class="check">✔</div>
        <h4 class="fw-bold text-dark">สำเร็จ!</h4>
        <p class="text-muted mb-0">{{ successMessage }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import api from "../services/api";

export default {
  data() {
    return {
      books: [],
      keyword: "",
      currentPage: 1,
      perPage: 15,

      bookModal: false,
      isEditing: false,
      loading: false,
      success: false,
      successMessage: "",

      form: { id: null, title: "", category: "", stock: 0, author: "" },
      selectedFile: null, // เก็บไฟล์ภาพที่เลือก
      imagePreview: null, // URL สำหรับ Preview รูปภาพ

      // รายชื่อ 20 หมวดหมู่
      categoryList: [
        "นิยาย/วรรณกรรม",
        "การ์ตูน/มังงะ",
        "จิตวิทยา/พัฒนาตนเอง",
        "ธุรกิจ/การลงทุน",
        "สารคดี/ประวัติศาสตร์",
        "วิทยาศาสตร์/เทคโนโลยี",
        "คอมพิวเตอร์/โปรแกรมมิ่ง",
        "สุขภาพ/การแพทย์",
        "อาหาร/โภชนาการ",
        "ท่องเที่ยว/นำเที่ยว",
        "ปรัชญา/ศาสนา",
        "ศิลปะ/การออกแบบ",
        "การศึกษา/ตำราเรียน",
        "ภาษาศาสตร์",
        "นิตยสาร/วารสาร",
        "กวีนิพนธ์",
        "กีฬา/งานอดิเรก",
        "นิยายสืบสวน/สยองขวัญ",
        "นิยายโรแมนติก",
        "ทั่วไป/อื่นๆ"
      ]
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
  },
  methods: {
    async loadBooks() {
      try {
        this.books = await api.get("/books").then((r) => r.data);
      } catch (error) {
        console.error("Failed to load books", error);
      }
    },
    openAddModal() {
      this.isEditing = false;
      this.resetForm();
      this.bookModal = true;
    },
    openEditModal(book) {
      this.isEditing = true;
      this.form = { ...book };
      this.imagePreview = book.image_url || null; // โหลดรูปเดิมถ้ามี
      this.selectedFile = null;
      this.bookModal = true;
    },
    closeModal() {
      this.bookModal = false;
      this.resetForm();
    },
    resetForm() {
      this.form = { id: null, title: "", category: "", stock: 0, author: "" };
      this.selectedFile = null;
      this.imagePreview = null;
    },
    onFileChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.selectedFile = file;
        this.imagePreview = URL.createObjectURL(file); // สร้าง Preview
      }
    },
    async submitBook() {
      if (!this.form.title || this.form.stock === "" || this.form.stock < 0) {
        alert("กรุณากรอกชื่อหนังสือและจำนวนสต็อกให้ถูกต้อง");
        return;
      }
      try {
        this.loading = true;

        // ต้องใช้ FormData เพื่อให้ส่งรูปภาพได้
        let formData = new FormData();
        formData.append("title", this.form.title);
        formData.append("author", this.form.author || "");
        formData.append("category", this.form.category || "");
        formData.append("stock", this.form.stock);
        
        if (this.selectedFile) {
          formData.append("image", this.selectedFile);
        }

        if (this.isEditing) {
          formData.append("_method", "PUT"); 
          await api.post(`/books/${this.form.id}`, formData, {
            headers: { "Content-Type": "multipart/form-data" }
          });
          this.successMessage = "อัปเดตข้อมูลหนังสือเรียบร้อยแล้ว";
        } else {
          await api.post("/books", formData, {
            headers: { "Content-Type": "multipart/form-data" }
          });
          this.successMessage = "เพิ่มหนังสือใหม่เรียบร้อยแล้ว";
        }

        this.bookModal = false;
        this.showSuccess();
        await this.loadBooks();
        window.dispatchEvent(new Event("dashboard-updated"));
      } catch (err) {
        console.error(err);
        alert("เกิดข้อผิดพลาดในการบันทึกข้อมูล กรุณาลองใหม่");
      } finally {
        this.loading = false;
      }
    },
    async deleteBook(id) {
      if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบหนังสือเล่มนี้?")) {
        try {
          await api.delete(`/books/${id}`);
          this.successMessage = "ลบหนังสือเรียบร้อยแล้ว";
          this.showSuccess();
          await this.loadBooks();
          window.dispatchEvent(new Event("dashboard-updated"));
        } catch (err) {
          alert("ไม่สามารถลบหนังสือได้");
        }
      }
    },
    showSuccess() {
      this.success = true;
      setTimeout(() => {
        this.success = false;
        this.resetForm();
      }, 2000);
    },
  },
  mounted() {
    this.loadBooks();
  },
};
</script>

<style scoped>
/* กำหนดความสูงและให้เลื่อนได้ในกล่องตาราง */
.table-scrollable {
  max-height: 60vh;
  overflow-y: auto;
}

/* ล็อคหัวตาราง */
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