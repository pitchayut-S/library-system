<template>
  <div class="container-fluid py-4 px-lg-5 pb-5">
    <div
      class="bg-primary text-white rounded-4 p-4 mb-4 shadow-sm d-flex justify-content-between align-items-center"
      style="background: linear-gradient(45deg, #2563eb, #3b82f6) !important"
    >
    <!-- <button class="btn btn-light text-primary fw-bold mb-4 shadow-sm rounded-pill px-4" @click="$router.go(-1)">
      &larr; กลับไปหน้าก่อนหน้า
    </button> -->
      <div>
        <h2 class="fw-bold mb-1">📚 สำรวจหนังสือ</h2>
        <p class="mb-0 opacity-75">ค้นหาและเลือกดูหนังสือจากหมวดหมู่ทั้งหมดของเรา</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-3">
        <div
          class="card border-0 shadow-sm rounded-4 sticky-top"
          style="top: 90px; z-index: 1"
        >
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3 text-dark">🏷️ หมวดหมู่หนังสือ</h5>

            <div class="list-group list-group-flush category-scroll pe-2">
              <button
                class="list-group-item list-group-item-action border-0 rounded-3 mb-1 fw-medium transition"
                :class="
                  selectedCategory === ''
                    ? 'bg-primary text-white shadow-sm'
                    : 'bg-light text-dark hover-bg'
                "
                @click="selectCategory('')"
              >
                📚 ทั้งหมด
              </button>

              <button
                v-for="cat in categoryList"
                :key="cat"
                class="list-group-item list-group-item-action border-0 rounded-3 mb-1 fw-medium transition"
                :class="
                  selectedCategory === cat
                    ? 'bg-primary text-white shadow-sm'
                    : 'bg-light text-dark hover-bg'
                "
                @click="selectCategory(cat)"
              >
                {{ cat }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-9">
        <div
          class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3"
        >
          <h3 class="fw-bold mb-0 text-dark">
            {{ selectedCategory ? selectedCategory : "หนังสือทั้งหมด" }}
            <span class="text-muted fs-5 fw-normal ms-2"
              >({{ filteredBooks.length }} เล่ม)</span
            >
          </h3>

          <div class="position-relative" style="max-width: 300px; width: 100%">
            <input
              v-model="searchQuery"
              type="text"
              class="form-control rounded-pill border-0 shadow-sm py-2 px-4 bg-white"
              placeholder="🔍 ค้นหาชื่อหนังสือ หรือผู้แต่ง..."
            />
          </div>
        </div>

        <div class="row g-4">
          <div
            v-for="book in filteredBooks"
            :key="book.id"
            class="col-xl-3 col-lg-4 col-md-4 col-sm-6"
          >
            <div
              class="card border-0 shadow-sm rounded-4 h-100 book-card overflow-hidden"
              @click="goToDetail(book.id)"
            >
              <div
                class="bg-light d-flex justify-content-center align-items-center position-relative"
                style="height: 220px; border-bottom: 1px solid #f1f5f9"
              >
                <img
                  v-if="book.image_url"
                  :src="book.image_url"
                  alt="ปกหนังสือ"
                  class="w-100 h-100"
                  style="object-fit: cover"
                />
                <span v-else class="fs-1 opacity-25">📖</span>

                <span
                  v-if="book.stock <= 0"
                  class="badge bg-danger position-absolute top-0 end-0 m-2 px-2 py-1 rounded-pill shadow-sm"
                  >หมด</span
                >
              </div>

              <div class="card-body d-flex flex-column p-3">
                <h6 class="fw-bold text-dark mb-1 text-truncate" :title="book.title">
                  {{ book.title }}
                </h6>
                <small class="text-muted mb-2 text-truncate d-block">{{
                  book.author || "ไม่ระบุผู้แต่ง"
                }}</small>

                <div
                  class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top"
                >
                  <span
                    :class="book.stock > 0 ? 'text-success' : 'text-danger'"
                    class="fw-bold small"
                  >
                    คงเหลือ: {{ book.stock }}
                  </span>
                  <button
                    class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm"
                    :disabled="book.stock <= 0"
                    @click.stop="goToBorrow(book)"
                  >
                    ยืม
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div v-if="filteredBooks.length === 0" class="col-12 text-center py-5">
            <div class="bg-white p-5 rounded-4 shadow-sm border-dashed">
              <div class="fs-1 mb-3 opacity-50">📭</div>
              <h4 class="fw-bold text-dark mb-2">ไม่พบหนังสือ</h4>
              <p class="text-muted mb-0">ไม่มีหนังสือในหมวดหมู่ หรือคำค้นหาที่คุณระบุ</p>
              <button
                class="btn btn-outline-primary mt-3 rounded-pill px-4"
                @click="clearFilters"
              >
                ดูหนังสือทั้งหมด
              </button>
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
      allBooks: [],
      searchQuery: "",
      selectedCategory: "",

      // รายชื่อหมวดหมู่ (ต้องตรงกับหน้า ManageBooks)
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
        "ทั่วไป/อื่นๆ",
      ],
    };
  },
  computed: {
    filteredBooks() {
      return this.allBooks.filter((book) => {
        // กรองตามหมวดหมู่
        const matchCategory =
          this.selectedCategory === "" || book.category === this.selectedCategory;

        // กรองตามคำค้นหา (ชื่อหนังสือ หรือ ผู้แต่ง)
        const keyword = this.searchQuery.toLowerCase();
        const matchSearch =
          (book.title?.toLowerCase() || "").includes(keyword) ||
          (book.author?.toLowerCase() || "").includes(keyword);

        return matchCategory && matchSearch;
      });
    },
  },
  methods: {
    async loadBooks() {
      try {
        this.allBooks = await api.get("/books").then((r) => r.data);
      } catch (error) {
        console.error("Failed to load books", error);
      }
    },
    goToDetail(id) {
      this.$router.push(`/book/${id}`);
    },
    selectCategory(category) {
      this.selectedCategory = category;
      // อัปเดต URL เพื่อให้สามารถก็อปปี้ลิงก์ส่งให้เพื่อนได้
      this.$router
        .push({ path: "/explore", query: { category: category || undefined } })
        .catch(() => {});
    },
    clearFilters() {
      this.searchQuery = "";
      this.selectCategory("");
    },
   
  },
  mounted() {
    this.loadBooks();
    // อ่านค่าหมวดหมู่จาก URL (ถ้ามีการส่งมาจากหน้าแรก)
    if (this.$route.query.category) {
      this.selectedCategory = this.$route.query.category;
    }
  },
  // เฝ้าดูการเปลี่ยน URL เพื่ออัปเดตหน้าจอทันที
  watch: {
    "$route.query.category"(newCat) {
      this.selectedCategory = newCat || "";
    },
  },
};
</script>

<style scoped>
/* แถบเลื่อนสำหรับหมวดหมู่ */
.category-scroll {
  max-height: 60vh;
  overflow-y: auto;
}
.category-scroll::-webkit-scrollbar {
  width: 5px;
}
.category-scroll::-webkit-scrollbar-track {
  background: transparent;
}
.category-scroll::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

/* เอฟเฟกต์การ์ดหนังสือ */
.book-card {
  transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
  cursor: pointer;
}
.book-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

.transition {
  transition: all 0.2s ease;
}
.hover-bg:hover {
  background-color: #e2e8f0 !important;
}
.border-dashed {
  border: 2px dashed #cbd5e1;
}
</style>
