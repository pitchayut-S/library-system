<template>
  <div class="container-fluid py-4 px-lg-5 pb-5">
    
    <div class="mb-4">
      <h2 class="fw-bold mb-1">⚙️ จัดการบัญชี</h2>
      <p class="text-muted mb-0">แก้ไขข้อมูลส่วนตัวและเปลี่ยนรหัสผ่านของคุณ</p>
    </div>

    <div class="row g-4">
      
      <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4 p-lg-5">
            <h5 class="fw-bold text-dark mb-4">📝 ข้อมูลส่วนตัว</h5>
            
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold mb-1">ชื่อ-นามสกุล</label>
              <input v-model="user.name" class="form-control bg-light border-0 py-2" placeholder="ชื่อของคุณ" />
            </div>
            
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold mb-1">อีเมล (ไม่สามารถแก้ไขได้)</label>
              <input :value="user.email" class="form-control bg-light border-0 py-2 text-muted" readonly disabled />
            </div>
            
            <button class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm" :disabled="loadingProfile" @click="updateProfile">
              <span v-if="loadingProfile" class="spinner-border spinner-border-sm me-2"></span>
              บันทึกข้อมูลส่วนตัว
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4 p-lg-5">
            <h5 class="fw-bold text-dark mb-4">🔒 เปลี่ยนรหัสผ่าน</h5>
            
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold mb-1">รหัสผ่านปัจจุบัน</label>
              <input type="password" v-model="pwdForm.current_password" class="form-control bg-light border-0 py-2" placeholder="••••••••" />
            </div>
            
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold mb-1">รหัสผ่านใหม่</label>
              <input type="password" v-model="pwdForm.password" class="form-control bg-light border-0 py-2" placeholder="••••••••" />
            </div>
            
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold mb-1">ยืนยันรหัสผ่านใหม่</label>
              <input type="password" v-model="pwdForm.password_confirmation" class="form-control bg-light border-0 py-2" placeholder="••••••••" />
            </div>
            
            <button class="btn btn-warning px-4 fw-bold rounded-pill shadow-sm" :disabled="loadingPwd" @click="updatePassword">
              <span v-if="loadingPwd" class="spinner-border spinner-border-sm me-2"></span>
              อัปเดตรหัสผ่าน
            </button>
          </div>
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
      user: { name: "", email: "" },
      pwdForm: { current_password: "", password: "", password_confirmation: "" },
      
      loadingProfile: false,
      loadingPwd: false,
      success: false,
      successMessage: ""
    };
  },
  methods: {
    // 1. โหลดข้อมูลผู้ใช้ปัจจุบัน
    async fetchUser() {
      try {
        const res = await api.get("/user");
        this.user = res.data;
      } catch (error) {
        console.error("Failed to load user");
      }
    },
    // 2. อัปเดตชื่อ
    async updateProfile() {
      if (!this.user.name) return alert("กรุณากรอกชื่อของคุณ");
      this.loadingProfile = true;
      try {
        await api.put("/user/profile", { name: this.user.name });
        this.showSuccess("อัปเดตข้อมูลส่วนตัวเรียบร้อยแล้ว");
      } catch (error) {
        alert("ไม่สามารถอัปเดตข้อมูลได้");
      } finally {
        this.loadingProfile = false;
      }
    },
    // 3. เปลี่ยนรหัสผ่าน
    async updatePassword() {
      if (!this.pwdForm.current_password || !this.pwdForm.password) {
        return alert("กรุณากรอกรหัสผ่านให้ครบ");
      }
      if (this.pwdForm.password !== this.pwdForm.password_confirmation) {
        return alert("รหัสผ่านใหม่และการยืนยันไม่ตรงกัน");
      }
      this.loadingPwd = true;
      try {
        await api.put("/user/password", this.pwdForm);
        this.showSuccess("เปลี่ยนรหัสผ่านเรียบร้อยแล้ว");
        this.pwdForm = { current_password: "", password: "", password_confirmation: "" };
      } catch (error) {
        alert("รหัสผ่านปัจจุบันไม่ถูกต้อง หรือเกิดข้อผิดพลาด");
      } finally {
        this.loadingPwd = false;
      }
    },
    showSuccess(msg) {
      this.successMessage = msg;
      this.success = true;
      setTimeout(() => {
        this.success = false;
      }, 2000);
    }
  },
  mounted() {
    this.fetchUser();
  }
};
</script>

<style scoped>
/* สไตล์ของ Popup สำเร็จ (แบบเดียวกับหน้าอื่นๆ) */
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
  from { transform: scale(0.8); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>