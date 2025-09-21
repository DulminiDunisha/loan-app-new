<script setup lang="ts">
import { ref } from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';

const form = useForm({
  email: ''
});

const loans = ref(usePage().props.loans || []);

// Search handler
const searchLoans = () => {
  form.get(route('loan.search'), {
    preserveState: true,
    onSuccess: () => {
      loans.value = usePage().props.loans || [];
    }
  });
};
</script>

<template>
  <div class="min-h-screen w-full bg-blue-400">
    <!-- Header -->
    <div class="bg-blue-400 p-8 w-full flex justify-between items-center">
      <h2 class="text-white text-2xl font-bold">Search Loan Applications</h2>
    </div>

    <!-- Search Bar -->
    <div class="px-8 py-6">
      <div class="flex space-x-2">
        <input v-model="form.email" type="email" placeholder="Enter Email Address"
          class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        <button @click="searchLoans" type="button"
          class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
          Search
        </button>
      </div>
    </div>

    <!-- Results as Cards -->
    <div class="px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" v-if="loans.length > 0">
      <div v-for="loan in loans" :key="loan.id"
        class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
        
        <h3 class="text-lg font-bold text-gray-800 mb-2">Loan ID: LB{{ loan.id }}</h3>
        
        <p class="text-sm text-gray-600"><span class="font-semibold">Name:</span> {{ loan.name }}</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">Email:</span> {{ loan.email }}</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">Tel:</span> {{ loan.tel }}</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">Occupation:</span> {{ loan.occupation }}</p>
        <p class="text-sm text-gray-600"><span class="font-semibold">Salary:</span> Rs.{{ loan.salary }}</p>
        
        <!-- Highlighted Status -->
        <div class="mt-4">
          <span class="px-3 py-1 text-sm font-bold rounded"
            :class="{
              'bg-green-200 text-green-900': loan.status === 'approved',
              'bg-red-200 text-red-900': loan.status === 'rejected',
              'bg-yellow-200 text-yellow-900': loan.status === 'pending'
            }">
            {{ loan.status }}
          </span>
        </div>
      </div>
    </div>

    <!-- No Results -->
    <div v-else class="px-8 py-6 text-white font-semibold">
      No loans found for this email.
    </div>
  </div>
</template>
