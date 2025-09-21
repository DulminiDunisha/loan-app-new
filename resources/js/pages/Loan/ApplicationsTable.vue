<script setup lang="ts">
import {ref} from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';

const successMessage = usePage().props.flash?.success || null

const applications =ref(usePage().props.applications)
</script>

<template>
<div class="min-h-screen w-full bg-blue-400">
  <div class="bg-blue-400 p-8 w-full flex justify-between items-center">
    <h2 class="text-white text-2xl font-bold">Loan Applications</h2>
    <Link :href="route('logout')" method="post" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
      Logout
    </Link>
  </div>

  <div v-if="successMessage" class="mx-8 mt-4 mb-4 p-3 rounded bg-green-100 text-green-800 text-center">
    {{ successMessage }}
  </div>


  

    

    <div class="px-8 overflow-x-auto">
      <table class="w-full border border-black text-sm  text-white">
        <thead class="bg-blue-400 ">
          <tr>
            <th class="px-6 py-3 border border-black">LOAN ID</th>
            <th class="px-6 py-3 border border-black">NAME</th>
            <th class="px-6 py-3 border border-black">EMAIL</th>
            <th class="px-6 py-3 border border-black">TEL</th>
            <th class="px-6 py-3 border border-black">OCCUPATION</th>
            <th class="px-6 py-3 border border-black">SALARY</th>
            <th class="px-6 py-3 border border-black">PAYSHEET</th>
            <th class="px-6 py-3 border border-black">EDIT</th>
            <th class="px-6 py-3 border border-black">DELETE</th>
            <th class="px-6 py-3 border border-black">APPROVE</th>
            <th class="px-6 py-3 border border-black">REJECT</th>
            <th class="px-6 py-3 border border-black">STATUS</th>




          </tr>
        </thead>

        <tbody>
          <tr v-for="application in applications" class="bg-blue-400 border-b border-black">
            <td class="px-6 py-4 border border-black">LB{{ application.id }}</td>
            <td class="px-6 py-4 border border-black">{{ application.name }}</td>
            <td class="px-6 py-4 border border-black">{{ application.email }}</td>
            <td class="px-6 py-4 border border-black">{{ application.tel }}</td>
            <td class="px-6 py-4 border border-black">{{ application.occupation }}</td>
            <td class="px-6 py-4 border border-black">Rs.{{ application.salary }}</td>
            <td class="px-6 py-4 border border-black"><a :href="'/file-storage/'+ application.paysheet" target="_blank" class="text-yellow-600 bg-gray-100 p-2">VIEW</a></td>


            <td class="px-6 py-4 border border-black"><Link :href="route('edit.application',application.id)" class="text-green-900 bg-gray-100 p-2">EDIT</Link></td>
            <td class="px-6 py-4 border border-black"><Link :href="route('delete.application', application.id)" method="delete" :preserve-state="false" class="text-red-500 bg-gray-100 p-2">DELETE</Link></td>
<td class="px-6 py-4 border border-black">
  <Link :href="route('approve.application', application.id)" 
        method="post" 
        :preserve-state="false" 
        class="text-green-500 bg-gray-100 p-2">
    APPROVE
  </Link>
</td>

<td class="px-6 py-4 border border-black">
  <Link :href="route('reject.application', application.id)" 
        method="post" 
        :preserve-state="false" 
        class="text-red-500 bg-gray-100 p-2">
    REJECT
  </Link>
</td>




<!-- STATUS Column -->
    <td class="px-6 py-4 border border-black font-bold text-center">
      {{ application.status }}
    </td>


            




          </tr>

        </tbody>
      </table>
    </div>
  </div>
</template>
