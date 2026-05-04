<template>
  <div class="card p-3 mb-4">
    <div class="d-flex">
      <input
        v-model="keyword"
        class="form-control me-2"
        placeholder="Search books..."
      />

      <button class="btn btn-primary me-2" @click="$emit('search', keyword)">
        Search
      </button>

      <button class="btn btn-secondary" @click="clear">
        Clear
      </button>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { keyword: '' }
  },

  methods: {
    clear() {
      this.keyword = ''
      this.$emit('search', '')
    }
  }
}
</script>