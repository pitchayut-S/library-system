<template>
  <div class="login-container">
    <div class="left-side">
      <div class="overlay">
        <h1 class="fw-bold">📚 ระบบห้องสมุด</h1>
        <p>ค้นหา ยืม-คืน และจัดการข้อมูลหนังสือได้อย่างง่ายดาย</p>
      </div>
    </div>

    <div class="right-side">
      <div class="login-card">
        <h3 class="mb-4 text-center fw-bold">🔐 เข้าสู่ระบบ</h3>

        <input
          v-model="email"
          type="email"
          class="form-control mb-3"
          placeholder="อีเมล (Email)"
          @keyup.enter="login"
        />

        <input
          v-model="password"
          type="password"
          class="form-control mb-2"
          placeholder="รหัสผ่าน (Password)"
          @keyup.enter="login"
        />

        <div class="d-flex justify-content-end mb-4">
          <a
            href="#"
            class="text-decoration-none small text-primary fw-bold"
            @click.prevent="forgotPassword"
          >
            ลืมรหัสผ่าน?
          </a>
        </div>

        <button
          class="btn btn-primary w-100 fw-bold py-2 mb-3 shadow-sm"
          @click="login"
          :disabled="loading || !email || !password"
        >
          <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
          {{ loading ? "กำลังตรวจสอบ..." : "เข้าสู่ระบบ" }}
        </button>

        <p class="text-center mt-3 mb-0 text-muted">
          ยังไม่มีบัญชีใช่ไหม?
          <a
            href="#"
            @click.prevent="$router.push('/register')"
            class="fw-bold text-decoration-none text-primary"
            style="cursor: pointer"
          >
            สมัครสมาชิก
          </a>
        </p>
      </div>
    </div>
  </div>

  <div v-if="showSuccess" class="popup-overlay">
    <div class="popup-card success">
      <div class="icon">✅</div>
      <h4 class="fw-bold">เข้าสู่ระบบสำเร็จ</h4>
      <p class="text-muted mb-0">กำลังพาท่านเข้าสู่ระบบ...</p>
    </div>
  </div>

  <div v-if="showError" class="popup-overlay">
    <div class="popup-card error">
      <div class="icon">❌</div>
      <h4 class="fw-bold">ไม่สามารถเข้าสู่ระบบได้</h4>
      <p class="text-danger fw-bold mb-0">{{ errorMessage }}</p>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      email: "",
      password: "",
      loading: false,
      showSuccess: false,
      showError: false,
      errorMessage: "",
    };
  },

  methods: {
    async login() {
      // เช็คว่ากรอกข้อมูลครบไหมก่อนส่งไป Backend
      if (!this.email || !this.password) {
        this.errorMessage = "กรุณากรอกอีเมลและรหัสผ่านให้ครบถ้วน";
        this.triggerError();
        return;
      }

      this.loading = true;
      this.showError = false;

      try {
        const res = await axios.post("/api/login", {
          email: this.email,
          password: this.password,
        });

        const token = res.data.token;
        localStorage.setItem("token", token);
        axios.defaults.headers.common["Authorization"] = "Bearer " + token;

        // โชว์ Popup เข้าสู่ระบบสำเร็จ
        this.showSuccess = true;

        setTimeout(() => {
          this.$router.push("/"); // พาไปหน้าแรกหลังจาก Login สำเร็จ
        }, 1500);
      } catch (err) {
        // ดักจับ Error แจ้งเตือนภาษาไทย
        if (err.response) {
          if (err.response.status === 404) {
            this.errorMessage = "ไม่พบอีเมลนี้ในระบบ กรุณาสมัครสมาชิก";
          } else if (err.response.status === 401) {
            this.errorMessage = "รหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง";
          } else {
            this.errorMessage = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
          }
        } else {
          this.errorMessage = "เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์";
        }

        this.triggerError();
      } finally {
        this.loading = false;
      }
    },

    triggerError() {
      this.showError = true;
      setTimeout(() => {
        this.showError = false;
      }, 2500);
    },

    forgotPassword() {
      alert("ระบบลืมรหัสผ่านกำลังอยู่ระหว่างการพัฒนา");
    },
  },
};
</script>

<style scoped>
.login-container {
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
.login-card {
  width: 420px;
  padding: 40px;
  border-radius: 20px;
  background: white;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
  animation: fadeIn 0.6s ease;
}
.login-card input {
  border-radius: 12px;
  padding: 12px;
}
.login-card button {
  border-radius: 12px;
  font-weight: bold;
  transition: all 0.2s;
}
.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(6px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}
.popup-card {
  width: 340px;
  padding: 30px;
  border-radius: 20px;
  text-align: center;
  background: white;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
  animation: zoomIn 0.3s ease;
}
.popup-card.success {
  border-top: 6px solid #10b981;
}
.popup-card.error {
  border-top: 6px solid #ef4444;
}
.popup-card .icon {
  font-size: 50px;
  margin-bottom: 10px;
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
@media (max-width: 768px) {
  .left-side {
    display: none;
  }
}
</style>
