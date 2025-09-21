<script setup lang="ts">
import { ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const application = ref(usePage().props.application)

const form = useForm({
  name: application.value.name,
  email: application.value.email,
  tel: application.value.tel,
  occupation: application.value.occupation,
  salary: application.value.salary,
  paysheet: null,
})

const successMessage = ref<string | null>(null);

function submit(event: Event) {
  event.preventDefault()
  form.post(route('application.update', application.value.id))
}

function handlePaysheetUpload(event: Event) {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  if (file) {
    form.paysheet = file
  }
}
</script>

<template>
  <div class="bg-blue-400 min-h-screen">
    <div class="flex items-center justify-center bg-blue-400">
      <h2 class="text-white text-3xl font-bold text-center mb-6 mt-6">
        Edit Loan Application
      </h2>
    </div>

    <div class="flex items-center justify-center bg-blue-400">
      <div class="w-full max-w-md">
        <div v-if="successMessage" class="mb-4 p-3 rounded bg-green-100 text-green-800 text-center">
          {{ successMessage }}
        </div>

        <form @submit="submit" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">

          <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">NAME</label>
            <input v-model="form.name" id="name" type="text" class="shadow appearance-none border rounded w-full py-2 px-3" required />
            <span v-if="form.errors.name" class="text-red-500 text-sm">{{ form.errors.name }}</span>
          </div>

          <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">E-MAIL</label>
            <input v-model="form.email" id="email" type="email" class="shadow appearance-none border rounded w-full py-2 px-3" required />
            <span v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</span>
          </div>

          <div class="mb-4">
            <label for="tel" class="block text-gray-700 text-sm font-bold mb-2">TEL</label>
            <input v-model="form.tel" id="tel" type="tel" class="shadow appearance-none border rounded w-full py-2 px-3" required />
            <span v-if="form.errors.tel" class="text-red-500 text-sm">{{ form.errors.tel }}</span>
          </div>

          <div class="mb-4">
            <label for="occupation" class="block text-gray-700 text-sm font-bold mb-2">OCCUPATION</label>
            <input v-model="form.occupation" id="occupation" type="text" class="shadow appearance-none border rounded w-full py-2 px-3" required />
            <span v-if="form.errors.occupation" class="text-red-500 text-sm">{{ form.errors.occupation }}</span>
          </div>

          <div class="mb-4">
            <label for="salary" class="block text-gray-700 text-sm font-bold mb-2">MONTHLY SALARY</label>
            <input v-model="form.salary" id="salary" type="number" class="shadow appearance-none border rounded w-full py-2 px-3" required />
            <span v-if="form.errors.salary" class="text-red-500 text-sm">{{ form.errors.salary }}</span>
          </div>

          <div class="mb-4">
            <label for="paysheet" class="block text-gray-700 text-sm font-bold mb-2">PAY SHEET (PDF)</label>
            <input
              id="paysheet"
              type="file"
              accept="application/pdf"
              @change="handlePaysheetUpload"
              class="shadow appearance-none border rounded w-full py-2 px-3"
            />
            <span v-if="form.errors.paysheet" class="text-red-500 text-sm">{{ form.errors.paysheet }}</span>

            <!-- Show existing paysheet link if available -->
            <div v-if="application.paysheet" class="mt-2 text-sm text-blue-600">
              Current: <a :href="'/file-storage/'+ application.paysheet" target="_blank" class="underline">View paysheet</a>
            </div>
          </div>

          <div class="flex items-center justify-center">
            <button type="submit" :disabled="form.processing" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
              {{ form.processing ? 'Updating...' : 'Update Application' }}
            </button>
          </div>




        </form>
      </div>
    </div>
  </div>
</template>