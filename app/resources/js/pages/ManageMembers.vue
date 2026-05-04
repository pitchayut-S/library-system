<template>
  <div class="container-fluid pb-5">
    <div class="mb-4 mt-2 d-flex justify-content-between align-items-center">
      <div>
        <h2 class="fw-bold mb-1">👥 Manage Members</h2>
        <p class="text-muted mb-0">Add, edit, or remove library members</p>
      </div>
      <button class="btn btn-primary px-4 fw-bold rounded-3 shadow-sm" @click="openAddModal">
        + Add Member
      </button>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
      <div class="card-body">
        <input v-model="keyword" class="form-control bg-light border-0 py-2" placeholder="Search members by name or ID..." />
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
      <div class="card-body pb-5 p-0">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="ps-4 py-3">Member ID</th>
              <th class="py-3">Name</th>
              <th class="py-3">Phone</th>
              <th class="py-3">Status</th>
              <th class="text-center py-3 pe-4">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="member in paginatedMembers" :key="member.id">
              <td class="ps-4 fw-medium">{{ member.member_code }}</td>
              <td class="fw-bold text-dark">{{ member.first_name }} {{ member.last_name }}</td>
              <td>{{ member.phone || '-' }}</td>
              <td><span class="badge bg-success px-2 py-1">Active</span></td>
              <td class="text-center pe-4">
                <div class="d-flex justify-content-center gap-2">
                  <button class="btn btn-outline-primary btn-sm px-3 fw-medium rounded-3" @click="openEditModal(member)">Edit</button>
                  <button class="btn btn-outline-danger btn-sm px-3 fw-medium rounded-3" @click="deleteMember(member.id)">Delete</button>
                </div>
              </td>
            </tr>
            <tr v-if="paginatedMembers.length === 0">
              <td colspan="5" class="text-center text-muted py-5">No members found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="memberModal" class="overlay">
      <div class="modal-box position-relative p-4 border-0">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" @click="closeModal"></button>
        <div class="d-flex align-items-center gap-3 mb-4 mt-2">
            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
              <span class="fs-5">{{ isEditing ? '✏️' : '👤' }}</span>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">{{ isEditing ? 'Edit Member' : 'Add New Member' }}</h5>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted small fw-bold mb-1">Member ID / Student ID *</label>
            <input v-model="form.member_code" class="form-control bg-light border-0 py-2" placeholder="e.g. STD-001" />
        </div>
        <div class="row mb-3">
            <div class="col-6">
                <label class="form-label text-muted small fw-bold mb-1">First Name *</label>
                <input v-model="form.first_name" class="form-control bg-light border-0 py-2" />
            </div>
            <div class="col-6">
                <label class="form-label text-muted small fw-bold mb-1">Last Name *</label>
                <input v-model="form.last_name" class="form-control bg-light border-0 py-2" />
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted small fw-bold mb-1">Phone Number</label>
            <input v-model="form.phone" class="form-control bg-light border-0 py-2" placeholder="08x-xxx-xxxx" />
        </div>
        <div class="d-flex justify-content-end gap-3">
          <button class="btn text-dark fw-bold" @click="closeModal">Cancel</button>
          <button class="btn btn-primary px-4 fw-bold rounded-3" @click="submitMember">{{ isEditing ? 'Save' : 'Add' }}</button>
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
      members: [],
      keyword: "",
      currentPage: 1,
      perPage: 10,
      memberModal: false,
      isEditing: false,
      form: { id: null, member_code: "", first_name: "", last_name: "", phone: "" },
    };
  },
  computed: {
    filteredMembers() {
      return this.members.filter(m => 
        (m.first_name + ' ' + m.last_name).toLowerCase().includes(this.keyword.toLowerCase()) ||
        m.member_code.toLowerCase().includes(this.keyword.toLowerCase())
      );
    },
    paginatedMembers() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredMembers.slice(start, start + this.perPage);
    }
  },
  methods: {
    async loadMembers() {
      try { this.members = await api.get("/members").then(r => r.data); } 
      catch (e) { console.error(e); }
    },
    openAddModal() { this.isEditing = false; this.resetForm(); this.memberModal = true; },
    openEditModal(member) { this.isEditing = true; this.form = { ...member }; this.memberModal = true; },
    closeModal() { this.memberModal = false; this.resetForm(); },
    resetForm() { this.form = { id: null, member_code: "", first_name: "", last_name: "", phone: "" }; },
    async submitMember() {
      if (!this.form.member_code || !this.form.first_name) return alert("Please fill required fields.");
      try {
        if (this.isEditing) await api.put(`/members/${this.form.id}`, this.form);
        else await api.post("/members", this.form);
        this.closeModal();
        this.loadMembers();
      } catch (e) { alert("Failed to save member"); }
    },
    async deleteMember(id) {
      if (confirm("Delete this member?")) {
        await api.delete(`/members/${id}`);
        this.loadMembers();
      }
    }
  },
  mounted() { this.loadMembers(); }
};
</script>

<style scoped>
.overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.45); backdrop-filter: blur(6px); display: flex; justify-content: center; align-items: center; z-index: 9999; }
.modal-box { background: white; border-radius: 24px; width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); animation: zoomIn 0.25s ease; }
@keyframes zoomIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>