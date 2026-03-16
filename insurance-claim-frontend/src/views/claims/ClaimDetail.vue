<script setup>

import { ref, onMounted } from "vue"
import { useRoute } from "vue-router"
import api from "../../api/axios"
import Navbar from "@/components/Navbar.vue"

const route = useRoute()

const claim = ref({})
const files = ref([])
const file = ref(null)

const loadClaim = async () => {

  const res = await api.get("/claims/" + route.params.id)

  claim.value = res.data
  files.value = res.data.files

}

const handleFile = (e) => {
  file.value = e.target.files[0]
}

const upload = async () => {

  const formData = new FormData()

  formData.append("file", file.value)

  await api.post(`/claims/${route.params.id}/upload`, formData)

  alert("File uploaded")

  loadClaim()

}

onMounted(loadClaim)


// FORMAT RUPIAH

const formatRupiah = (amount) => {

  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0
  }).format(amount)

}


// FORMAT TANGGAL INDONESIA

const formatTanggal = (date) => {

  return new Date(date).toLocaleDateString("id-ID", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  })

}

</script>

<template>

<Navbar />

<div class="min-h-screen bg-gray-100 py-8">

<div class="p-6 max-w-5xl mx-auto">

<h2 class="text-2xl font-bold mb-6 text-gray-800">
Claim Detail
</h2>

<!-- CLAIM INFO -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Claim Information
</h3>

<div class="grid grid-cols-2 gap-6 text-sm">

<div>
<p class="text-gray-500">Title</p>
<p class="font-medium">{{ claim.title }}</p>
</div>

<div>
<p class="text-gray-500">Status</p>

<span
class="mt-1 inline-block px-3 py-1 rounded text-xs font-medium"
:class="{
'bg-yellow-100 text-yellow-700': claim.status === 'pending',
'bg-blue-100 text-blue-700': claim.status === 'verified',
'bg-green-100 text-green-700': claim.status === 'approved',
'bg-red-100 text-red-700': claim.status === 'rejected'
}"
>
{{ claim.status }}
</span>

</div>

<div class="col-span-2">
<p class="text-gray-500">Description</p>
<p class="font-medium">{{ claim.description }}</p>
</div>

<div>
<p class="text-gray-500">Amount</p>
<p class="font-semibold text-lg text-green-600">
{{ formatRupiah(claim.amount) }}
</p>
</div>

<div>
<p class="text-gray-500">Waktu Transaksi</p>
<p class="font-medium">
{{ formatTanggal(claim.created_at) }}
</p>
</div>

</div>

</div>

<!-- FILE LIST -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Claim Files
</h3>

<div v-if="files.length === 0" class="text-gray-500">
Belum ada file diupload
</div>

<table v-else class="w-full text-left">

<thead class="bg-gray-100 text-sm text-gray-600">

<tr>

<th class="p-3">File</th>
<th class="p-3">Action</th>

</tr>

</thead>

<tbody>

<tr
v-for="file in files"
:key="file.id"
class="border-t hover:bg-gray-50"
>

<td class="p-3">

{{ file.file_path.split('/').pop() }}

</td>

<td class="p-3">

<a
:href="'http://localhost/insurance-claim/public/' + file.file_path"
target="_blank"
class="text-blue-600 hover:underline"
>

View File

</a>

</td>

</tr>

</tbody>

</table>

</div>

<!-- UPLOAD FILE -->

<div class="bg-white shadow rounded-lg p-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Upload File
</h3>

<div class="flex items-center gap-4">

<input
type="file"
@change="handleFile"
class="border rounded px-3 py-2"
/>

<button
@click="upload"
class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
>

Upload

</button>

</div>

</div>

</div>

</div>

</template>