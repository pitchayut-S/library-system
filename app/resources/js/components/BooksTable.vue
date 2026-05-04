<template>
  <table class="table table-hover">

    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Book</th>
        <th>Stock</th>
      </tr>
    </thead>

    <tbody>
      <tr v-for="book in books" :key="book.id">
        <td>{{ book.id }}</td>
        <td>{{ book.title }}</td>
        <td>{{ book.stock }}</td>
      </tr>
    </tbody>

  </table>
</template>

<script>
export default {
  props: ['books']
}
</script>