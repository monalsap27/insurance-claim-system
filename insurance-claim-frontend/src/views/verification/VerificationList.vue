<script setup>

import { ref, onMounted, computed, watch } from "vue"
import { useRoute } from "vue-router"
import api from "../../api/axios"
import Navbar from "@/components/Navbar.vue"

const route = useRoute()

const claims = ref([])
const search = ref("")
const currentPage = ref(1)

const perPage = 5

const load = async () => {

  try {

    const res = await api.get("/claims")

    // hanya claim pending
    claims.value = res.data.filter(c => c.status === "pending")

  } catch (err) {

    console.error(err)

  }

}

onMounted(load)

watch(() => route.query.refresh, () => {

  load()

})

const filteredClaims = computed(() => {

  return claims.value.filter(c =>
    c.title.toLowerCase().includes(search.value.toLowerCase())
  )

})

const totalPages = computed(() =>
  Math.ceil(filteredClaims.value.length / perPage)
)

const paginatedClaims = computed(() => {

  const start = (currentPage.value - 1) * perPage
  const end = start + perPage

  return filteredClaims.value.slice(start, end)

})

</script>

<template>

<Navbar />

<div class="min-h-screen bg-gray-100 py-8">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-2xl font-bold mb-6">
Verification List
</h2>

<!-- Search -->

<div class="mb-4">

<input
v-model="search"
placeholder="Search claim..."
class="border rounded px-3 py-2 w-64"
/>

</div>

<!-- Table -->

<div class="bg-white shadow rounded-lg overflow-hidden">

<table class="w-full text-left">

<thead class="bg-gray-50 text-gray-600">

<tr>

<th class="p-4">Title</th>
<th class="p-4">Amount</th>
<th class="p-4">Action</th>

</tr>

</thead>

<tbody>

<tr
v-for="claim in paginatedClaims"
:key="claim.id"
class="border-t hover:bg-gray-50"
>

<td class="p-4">
{{ claim.title }}
</td>

<td class="p-4">

{{ new Intl.NumberFormat("id-ID", {
style: "currency",
currency: "IDR",
minimumFractionDigits: 0
}).format(claim.amount) }}

</td>

<td class="p-4">

<router-link
:to="'/claims-verif/' + claim.id"
class="text-blue-600 hover:underline"
>

Review

</router-link>

</td>

</tr>

<tr v-if="paginatedClaims.length === 0">

<td colspan="3" class="text-center p-6 text-gray-400">

No claims to verify

</td>

</tr>

</tbody>

</table>

</div>

<!-- Pagination -->

<div class="flex justify-center gap-2 mt-6">

<button
v-for="page in totalPages"
:key="page"
@click="currentPage = page"
class="px-3 py-1 border rounded"
:class="page === currentPage ? 'bg-blue-500 text-white' : ''"
>

{{ page }}

</button>

</div>

</div>

</div>

</template>