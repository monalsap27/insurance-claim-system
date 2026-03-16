<script setup>

import { ref, onMounted, computed, watch } from "vue"
import api from "../../api/axios"
import Navbar from "@/components/Navbar.vue"

const claims = ref([])
const search = ref("")
const currentPage = ref(1)

const perPage = 5

const load = async () => {

  try {

    const res = await api.get("/claims")

    claims.value = res.data.filter(c => c.status === "verified")

  } catch (err) {

    console.error(err)

  }

}

onMounted(load)


// reset page kalau search berubah
watch(search, () => {
  currentPage.value = 1
})


// filter
const filteredClaims = computed(() => {

  return claims.value.filter(c =>
    c.title.toLowerCase().includes(search.value.toLowerCase())
  )

})


// total halaman
const totalPages = computed(() =>
  Math.ceil(filteredClaims.value.length / perPage)
)


// data per halaman
const paginatedClaims = computed(() => {

  const start = (currentPage.value - 1) * perPage
  const end = start + perPage

  return filteredClaims.value.slice(start, end)

})


// format rupiah
const formatRupiah = (amount) => {

  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0
  }).format(amount)

}

</script>


<template>

<Navbar />

<div class="min-h-screen bg-gray-100 py-8">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-2xl font-bold text-gray-800 mb-6">
Approve Claim List
</h2>


<!-- Search -->

<div class="bg-white shadow rounded-lg p-4 mb-6 flex justify-between items-center">

<input
v-model="search"
placeholder="Search claim..."
class="border rounded px-3 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-blue-500"
/>

<p class="text-sm text-gray-500">
Total Claims: {{ filteredClaims.length }}
</p>

</div>


<!-- Table -->

<div class="bg-white shadow rounded-lg overflow-hidden">

<table class="w-full text-left">

<thead class="bg-gray-50 text-gray-600 text-sm">

<tr>

<th class="p-4">Title</th>
<th class="p-4">Amount</th>
<th class="p-4">User</th>
<th class="p-4">Status</th>
<th class="p-4">Action</th>

</tr>

</thead>

<tbody>

<tr v-if="paginatedClaims.length === 0">

<td colspan="5" class="text-center py-8 text-gray-400">

No claims waiting approval

</td>

</tr>

<tr
v-for="claim in paginatedClaims"
:key="claim.id"
class="border-t hover:bg-gray-50 transition"
>

<td class="p-4 font-medium text-gray-700">
{{ claim.title }}
</td>

<td class="p-4">
{{ formatRupiah(claim.amount) }}
</td>

<td class="p-4">
{{ claim.user?.name }}
</td>

<td class="p-4">

<span
class="px-3 py-1 text-xs rounded-full font-medium"
:class="{
'bg-blue-100 text-blue-700': claim.status === 'verified',
'bg-green-100 text-green-700': claim.status === 'approved',
'bg-red-100 text-red-700': claim.status === 'rejected'
}"
>
{{ claim.status }}
</span>

</td>

<td class="p-4">

<router-link
:to="'/claims-approve/' + claim.id"
class="text-blue-600 hover:text-blue-800 font-medium"
>

Review

</router-link>

</td>

</tr>

</tbody>

</table>

</div>


<!-- Pagination -->

<div
v-if="totalPages > 1"
class="flex justify-between items-center mt-6"
>

<p class="text-sm text-gray-500">

Page {{ currentPage }} of {{ totalPages }}

</p>

<div class="flex gap-2">

<button
@click="currentPage--"
:disabled="currentPage === 1"
class="px-3 py-1 border rounded disabled:opacity-50"
>
Prev
</button>

<button
v-for="page in totalPages"
:key="page"
@click="currentPage = page"
class="px-3 py-1 border rounded text-sm"
:class="page === currentPage ? 'bg-blue-600 text-white border-blue-600' : 'bg-white hover:bg-gray-100'"
>
{{ page }}
</button>

<button
@click="currentPage++"
:disabled="currentPage === totalPages"
class="px-3 py-1 border rounded disabled:opacity-50"
>
Next
</button>

</div>

</div>

</div>

</div>

</template>