<template>
<!-- chart -->
    <div class="card shadow-sm p-3 mb-4">
      <h5>📊 Stock Overview</h5>
      <canvas id="chart"></canvas>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Book</th>
            <th>Stock</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="book in filteredBooks" :key="book.id">
            <td>{{ book.id }}</td>

            <!-- Book -->
            <td>
              <strong>{{ book.title }}</strong
              ><br />
              <small class="text-muted">{{ book.author }}</small>
            </td>

            <!-- Stock -->
            <td>{{ book.stock }}</td>

            <!-- Status -->
            <td>
              <span class="badge bg-success" v-if="book.stock > 0">
                In Stock ({{ book.stock }})
              </span>
              <span class="badge bg-danger" v-else> Out of Stock </span>
            </td>

            <!-- Actions -->
            <td class="text-center">
              <div class="btn-group">
                <button
                  class="btn btn-sm btn-primary"
                  @click="openModal('borrow', book.id)"
                  :disabled="book.stock <= 0"
                >
                  Borrow
                </button>

                <button
                  class="btn btn-sm btn-success"
                  @click="openModal('return', book.id)"
                >
                  Return
                </button>

                <button class="btn btn-sm btn-outline-secondary" @click="downloadXML">
                  XML
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    </template>