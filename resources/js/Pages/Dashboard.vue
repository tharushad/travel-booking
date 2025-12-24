<script setup>
import { Head } from '@inertiajs/vue3'
</script>

<template>
  <Head title="Dashboard" />
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Travel Booking System</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <a href="/quotations/create" class="block p-6 bg-white rounded-lg border hover:shadow-lg transition">
        <h2 class="text-xl font-semibold mb-2">Create Quotation</h2>
        <p class="text-gray-600">Start a new quotation for a client.</p>
      </a>
      <!-- Add more dashboard cards here -->
    </div>
  </div>
</template>

