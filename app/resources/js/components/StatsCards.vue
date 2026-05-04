<template>
  <div class="row g-3 mb-4">

    <div class="col-md-4">
      <div class="card bg-primary text-white p-3">
        <h6>Total Books</h6>
        <h2>{{ stats.total_books }}</h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card bg-success text-white p-3">
        <h6>Total Stock</h6>
        <h2>{{ stats.total_stock }}</h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card bg-danger text-white p-3">
        <h6>Borrowed</h6>
        <h2>{{ stats.borrowed }}</h2>
      </div>
    </div>

  </div>
</template>

<script>
export default {
  props: ['stats']
}
</script>