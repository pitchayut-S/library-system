<template>
  <div class="register-container">
    <div class="left-side">
      <div class="overlay">
        <h1 class="fw-bold">📚 สมัครสมาชิกห้องสมุด</h1>
        <p>สร้างบัญชีของคุณเพื่อเริ่มต้นใช้งานและยืมหนังสือ</p>
      </div>
    </div>

    <div class="right-side">
      <div class="register-card">
        <h3 class="mb-3 text-center fw-bold">📝 สมัครสมาชิก</h3>

        <input v-model="name" class="form-control mb-3" placeholder="ชื่อ - นามสกุล" />

        <input
          v-model="email"
          type="email"
          class="form-control mb-1"
          :class="{ 'is-invalid': emailError }"
          placeholder="อีเมล (Email)"
        />
        <div v-if="emailError" class="text-danger small mb-2 px-1 fw-bold">
          ⚠️ {{ emailError }}
        </div>
        <div v-else-if="email && !isValidEmail" class="text-danger small mb-2 px-1">
          ⚠️ อีเมลต้องมีเครื่องหมาย @
        </div>
        <div v-else class="mb-3"></div>

        <input
          v-model="password"
          type="password"
          class="form-control mb-2"
          placeholder="รหัสผ่าน (Password)"
        />

        <div class="password-criteria bg-white p-3 rounded-3 border mb-4 small">
          <p class="fw-bold mb-2 text-dark" style="font-size: 0.85rem">
            เงื่อนไขรหัสผ่านความปลอดภัยสูง:
          </p>
          <div class="d-flex flex-column gap-1" style="font-size: 0.8rem">
            <span :class="hasLength ? 'text-success fw-bold' : 'text-muted'">
              <span v-if="hasLength">✅</span><span v-else>❌</span> ความยาวอย่างน้อย 10
              ตัวอักษร
            </span>
            <span :class="hasUpper ? 'text-success fw-bold' : 'text-muted'">
              <span v-if="hasUpper">✅</span><span v-else>❌</span> มีตัวอักษรพิมพ์ใหญ่
              (A-Z) อย่างน้อย 1 ตัว
            </span>
            <span :class="hasLower ? 'text-success fw-bold' : 'text-muted'">
              <span v-if="hasLower">✅</span><span v-else>❌</span> มีตัวอักษรพิมพ์เล็ก
              (a-z) อย่างน้อย 1 ตัว
            </span>
            <span :class="hasNumber ? 'text-success fw-bold' : 'text-muted'">
              <span v-if="hasNumber">✅</span><span v-else>❌</span> มีตัวเลข (0-9)
              อย่างน้อย 1 ตัว
            </span>
            <span :class="hasSpecial ? 'text-success fw-bold' : 'text-muted'">
              <span v-if="hasSpecial">✅</span><span v-else>❌</span> มีอักขระพิเศษ (เช่น
              !@#$%) อย่างน้อย 1 ตัว
            </span>
          </div>
        </div>

        <button
          class="btn btn-success w-100 mb-3 fw-bold py-2 shadow-sm"
          @click="openModal"
          :disabled="!isFormValid"
        >
          สมัครสมาชิก
        </button>

        <p class="text-center mb-0 text-muted">
          มีบัญชีอยู่แล้วใช่ไหม?
          <router-link to="/login" class="fw-bold text-decoration-none text-primary">
            เข้าสู่ระบบ
          </router-link>
        </p>
      </div>
    </div>

    <div class="modal fade" id="registerModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold">📝 ยืนยันการสมัครสมาชิก</h5>
            <button
              class="btn-close shadow-none"
              data-bs-dismiss="modal"
              @click="loading = false"
            ></button>
          </div>
          <div class="modal-body text-muted">
            <p>คุณต้องการสร้างบัญชีด้วยข้อมูลนี้ใช่หรือไม่?</p>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button
              class="btn btn-light w-100 fw-bold text-muted mb-2"
              data-bs-dismiss="modal"
              @click="loading = false"
            >
              ยกเลิก
            </button>
            <button
              class="btn btn-primary w-100 fw-bold m-0"
              @click="confirmRegister"
              :disabled="loading"
            >
              <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
              {{ loading ? "กำลังดำเนินการ..." : "ยืนยันและสมัครสมาชิก" }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div
      class="toast show position-fixed top-0 end-0 m-4 shadow-lg border-0"
      v-if="showSuccess"
      style="z-index: 1055"
    >
      <div class="toast-body bg-success text-white fw-bold rounded">
        {{ successMessage }}
      </div>
    </div>

    <div
      class="toast show position-fixed top-0 end-0 m-4 shadow-lg border-0"
      v-if="showError"
      style="z-index: 1055"
    >
      <div class="toast-body bg-danger text-white fw-bold rounded">
        {{ errorMessage }}
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      name: "",
      email: "",
      password: "",
      success: false,
      loading: false,
      showSuccess: false,
      showError: false,
      successMessage: "",
      errorMessage: "",
      emailError: "",
    };
  },
  computed: {
    isValidEmail() {
      return this.email.includes("@");
    },
    hasLength() {
      return this.password.length >= 10;
    },
    hasUpper() {
      return /[A-Z]/.test(this.password);
    },
    hasLower() {
      return /[a-z]/.test(this.password);
    },
    hasNumber() {
      return /[0-9]/.test(this.password);
    },
    hasSpecial() {
      return /[!@#$%^&*(),.?":{}|<>\-_+=]/.test(this.password);
    },
    isPasswordValid() {
      return (
        this.hasLength &&
        this.hasUpper &&
        this.hasLower &&
        this.hasNumber &&
        this.hasSpecial
      );
    },
    isFormValid() {
      return this.name.trim() !== "" && this.isValidEmail && this.isPasswordValid;
    },
  },
  watch: {
    email() {
      this.emailError = "";
    },
  },
  methods: {
    openModal() {
      const modal = new bootstrap.Modal(document.getElementById("registerModal"));
      modal.show();
    },

    async confirmRegister() {
      this.loading = true;
      this.showError = false;
      this.emailError = "";

      try {
        const res = await axios.post("/api/register", {
          name: this.name,
          email: this.email,
          password: this.password,
        });

        // รับ Token จาก Backend มาเก็บไว้ในระบบ (Auto-Login)
        const token = res.data.token;
        localStorage.setItem("token", token);
        axios.defaults.headers.common["Authorization"] = "Bearer " + token;

        // สมัครสำเร็จ: ปิด Modal
        const modalEl = document.getElementById("registerModal");
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
        document.querySelectorAll(".modal-backdrop").forEach((el) => el.remove());

        this.successMessage = "✅ สมัครสมาชิกและเข้าสู่ระบบสำเร็จ!";
        this.showSuccess = true;

        setTimeout(() => {
          this.$router.push("/");
        }, 1500);
      } catch (err) {
        if (err.response && err.response.status === 422) {
          if (err.response.data.errors && err.response.data.errors.email) {
            this.emailError = "อีเมลนี้ถูกลงทะเบียนใช้งานแล้ว กรุณาใช้อีเมลอื่น";
            this.errorMessage = "❌ ข้อมูลไม่ถูกต้อง";
          } else {
            this.errorMessage = "❌ กรุณาตรวจสอบข้อมูลอีกครั้ง";
          }
        } else {
          this.errorMessage = "❌ เกิดข้อผิดพลาดในการสมัครสมาชิก";
        }

        const modalEl = document.getElementById("registerModal");
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
        document.querySelectorAll(".modal-backdrop").forEach((el) => el.remove());

        this.showError = true;
        setTimeout(() => {
          this.showError = false;
        }, 3000);
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.register-container {
  display: flex;
  height: 100vh;
}
.left-side {
  flex: 1;
  background: url("https://images.unsplash.com/photo-1521587760476-6c12a4b040da")
    no-repeat center;
  background-size: cover;
  position: relative;
  overflow: hidden;
}
.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  z-index: 1;
}
.right-side {
  flex: 1;
  position: relative;
  z-index: 2;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f8fafc;
}
.register-card {
  width: 450px;
  padding: 40px 30px;
  border-radius: 20px;
  background: white;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
  animation: fadeIn 0.5s ease;
}
.password-criteria span {
  transition: all 0.3s ease;
}
@media (max-width: 768px) {
  .left-side {
    display: none;
  }
}
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
