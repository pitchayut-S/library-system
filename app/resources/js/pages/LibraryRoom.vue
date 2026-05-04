<template>
  <div>
    <div class="hero-section text-center text-white p-5 shadow-sm">
      <div class="container py-5">
        <h1 class="display-3 fw-bold mb-3 text-shadow">
          ค้นพบโลกใบใหม่ผ่านหน้าหนังสือ 🌍
        </h1>
        <p class="fs-4 opacity-75 mb-4 text-shadow">
          ห้องสมุดของเรามีหนังสือมากมายรอให้คุณมาค้นหาและยืมไปอ่าน
        </p>
        <div class="d-flex justify-content-center">
          <div class="input-group w-75 shadow-lg rounded-pill overflow-hidden">
            <span class="input-group-text bg-white border-0 ps-4 fs-5">🔍</span>
            <input
              v-model="searchKeyword"
              @keyup.enter="handleSearch"
              type="text"
              class="form-control form-control-lg border-0 py-3 ps-2"
              placeholder="ค้นหาชื่อหนังสือ, ผู้แต่ง หรือหมวดหมู่ที่ต้องการ..."
            />
            <button class="btn btn-primary px-5 fw-bold" @click="handleSearch">
              ค้นหา
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white py-5 border-bottom">
      <div class="container py-4">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-lg-8">
            <h2 class="display-6 fw-bold text-dark mb-3">
              เริ่มต้นใช้งานง่ายๆ ใน 3 ขั้นตอน
            </h2>
            <p class="text-muted fs-5">
              ระบบจัดการห้องสมุดที่ทันสมัย ค้นหาง่าย ยืม-คืนสะดวกรวดเร็ว
            </p>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center hover-card bg-light">
              <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px">
                <span class="fs-3">🔍</span>
              </div>
              <h5 class="fw-bold">1. ค้นหาหนังสือ</h5>
              <p class="text-muted small mb-0">
                ค้นหาหนังสือที่คุณสนใจผ่านระบบหมวดหมู่ หรือชื่อผู้แต่งได้อย่างง่ายดาย
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center hover-card bg-light">
              <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px">
                <span class="fs-3">📖</span>
              </div>
              <h5 class="fw-bold">2. ตรวจสอบสถานะ</h5>
              <p class="text-muted small mb-0">
                ดูรายละเอียดหนังสือ เรื่องย่อ และเช็คจำนวนคงเหลือในสต็อกแบบเรียลไทม์
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center hover-card bg-light">
              <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px">
                <span class="fs-3">🔄</span>
              </div>
              <h5 class="fw-bold">3. ยืมและคืน</h5>
              <p class="text-muted small mb-0">
                เข้าสู่ระบบเพื่อทำรายการยืมออนไลน์ และตรวจสอบกำหนดส่งคืนได้ตลอดเวลา
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container-fluid px-lg-5 px-3 py-5 bg-light">
      
      <div v-if="isLoading" class="text-center py-5 text-muted">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="fw-bold text-dark">กำลังจัดเตรียมหนังสือ...</h4>
        <p>รอสักครู่นะครับ ห้องสมุดกำลังเปิดให้บริการ 📚</p>
      </div>

      <div v-else>
        <div v-for="cat in libraryCategories" :key="cat.name" class="mb-5">
          
          <div class="d-flex justify-content-between align-items-end mb-4 px-2 border-bottom pb-2">
            <h3 class="fw-bold text-dark mb-0">
              {{ cat.icon }} <span class="ms-2">{{ cat.name }}</span>
            </h3>
            <router-link
              :to="{ path: '/explore', query: { category: cat.keyword } }"
              class="text-decoration-none fw-bold text-primary"
            >
              ดูทั้งหมด &rarr;
            </router-link>
          </div>

          <div class="d-flex gap-4 overflow-auto pb-4 px-2 hide-scrollbar row-scroll">
            
            <div
              v-for="book in groupedBooks[cat.name]"
              :key="book.id"
              class="card border-0 shadow-sm rounded-4 flex-shrink-0 book-card"
              style="width: 240px"
              @click="goToDetail(book.id)"
            >
              <div
                class="bg-light rounded-top-4 d-flex justify-content-center align-items-center position-relative"
                style="height: 320px; border-bottom: 2px solid #e2e8f0"
              >
                <img
                  v-if="book.image_url"
                  :src="book.image_url"
                  alt="ปกหนังสือ"
                  class="w-100 h-100 rounded-top-4"
                  style="object-fit: cover"
                />
                <span v-else class="fs-1 opacity-25">📖</span>
                <span
                  v-if="book.stock <= 0"
                  class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow-sm"
                  >หมด</span
                >
              </div>

              <div class="card-body d-flex flex-column">
                <h5 class="fw-bold text-truncate mb-1 text-dark" :title="book.title">
                  {{ book.title }}
                </h5>
                <small class="text-muted mb-3 text-truncate">{{
                  book.author || "ไม่ระบุผู้แต่ง"
                }}</small>

                <div class="mt-auto pt-2 border-top">
                  <span
                    :class="book.stock > 0 ? 'text-success' : 'text-danger'"
                    class="fw-bold small"
                  >
                    {{ book.stock > 0 ? "คงเหลือ: " + book.stock + " เล่ม" : "ไม่มีในสต็อก" }}
                  </span>
                </div>
              </div>
            </div>

            <div
              v-if="!groupedBooks[cat.name] || groupedBooks[cat.name].length === 0"
              class="w-100 text-center py-5 bg-white rounded-4 border border-dashed text-muted"
            >
              <div class="fs-1 mb-2">📚</div>
              ยังไม่มีหนังสือในหมวดหมู่นี้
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
      isLoading: true,
      searchKeyword: "",
      libraryCategories: [
        { name: "ยอดนิยม (Popular)", icon: "🔥", keyword: "ยอดนิยม" },
        { name: "การ์ตูน (Comics)", icon: "🦸‍♂️", keyword: "การ์ตูน" },
        { name: "นิยาย (Novels)", icon: "🌌", keyword: "นิยาย" },
        { name: "นิตยสาร (Magazines)", icon: "📰", keyword: "นิตยสาร" },
        { name: "สารคดี (Documentary)", icon: "🌍", keyword: "สารคดี" },
        { name: "สูตรอาหาร (Cookbooks)", icon: "🍳", keyword: "อาหาร" },
        { name: "หมวดหมู่อื่นๆ (Others)", icon: "📦", keyword: "" },
      ],
    };
  },
  computed: {
    // ใช้ Computed จัดกลุ่มหนังสือล่วงหน้า (ทำให้เร็วกว่าการใช้ method ใน HTML มาก)
    groupedBooks() {
      const groups = {};
      const specificKeywords = this.libraryCategories.filter(c => c.keyword).map(c => c.keyword);

      this.libraryCategories.forEach(cat => {
        if (!cat.keyword) {
          // หมวดหมู่อื่นๆ
          groups[cat.name] = this.allBooks.filter(b => !specificKeywords.some(k => (b.category || '').includes(k)));
        } else {
          // หมวดหมู่ปกติ
          groups[cat.name] = this.allBooks.filter(b => (b.category || '').includes(cat.keyword));
        }
      });
      return groups;
    }
  },
  methods: {
    async loadBooks() {
      this.isLoading = true; // เริ่มโหลด
      try {
        this.allBooks = await api.get("/books").then((r) => r.data);
      } catch (error) {
        console.error("Failed to load books", error);
      } finally {
        this.isLoading = false; // โหลดเสร็จแล้ว (ไม่ว่าจะสำเร็จหรือ Error)
      }
    },
    filterByCategory(keyword) {
      if (!keyword) {
        const specificKeywords = this.libraryCategories
          .filter((c) => c.keyword)
          .map((c) => c.keyword);
        return this.allBooks.filter(
          (b) => !specificKeywords.some((k) => (b.category || "").includes(k))
        );
      }
      return this.allBooks.filter((b) => (b.category || "").includes(keyword));
    },
    goToDetail(id) {
      this.$router.push(`/book/${id}`);
    },
    handleSearch() {
      if (this.searchKeyword.trim() !== "") {
        // ถ้ามีการพิมพ์คำค้นหา ให้เด้งไปหน้า Explore พร้อมส่งคำค้นหาไปที่ URL
        this.$router.push({ path: '/explore', query: { search: this.searchKeyword.trim() } });
      } else {
        // ถ้าปล่อยว่างแล้วกดค้นหา ให้ไปหน้า Explore แบบแสดงทั้งหมด
        this.$router.push('/explore');
      }
    },
  },
  mounted() {
    this.loadBooks();
    if (this.$route.query.category) {
      this.selectedCategory = this.$route.query.category;
    }
    
    //  ดึงค่า 'คำค้นหา' จาก URL (ถ้ามีการส่งมาจากหน้าแรก)
    if (this.$route.query.search) {
      this.searchQuery = this.$route.query.search;
    }
  },
  watch: {
    //  เปลี่ยนมาใช้การจับตาดู query ทั้งก้อนแทน
    '$route.query'(newQuery) {
      this.selectedCategory = newQuery.category || "";
      this.searchQuery = newQuery.search || "";
    }
  }
};
</script>

<style scoped>
.hero-section {
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.9), rgba(15, 23, 42, 0.9)),
    url("https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2000&auto=format&fit=crop")
      center/cover no-repeat;
}

.text-shadow {
  text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.border-dashed {
  border-style: dashed !important;
}

.book-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  cursor: pointer;
}
.book-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
}

.hover-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
}

.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
.row-scroll {
  padding-bottom: 20px;
}
</style>
