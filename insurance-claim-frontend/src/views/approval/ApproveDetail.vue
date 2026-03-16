<script setup>

import { ref, onMounted } from "vue"
import { useRoute, useRouter } from "vue-router"
import api from "../../api/axios"
import Navbar from "@/components/Navbar.vue"

const route = useRoute()
const router = useRouter()

const claim = ref(null)
const loading = ref(true)

const load = async () => {

  try {

    const res = await api.get("/claims/" + route.params.id)

    claim.value = res.data

  } catch (err) {

    console.error(err)
    alert("Failed load claim")

  } finally {

    loading.value = false

  }

}


// format rupiah
const formatRupiah = (amount) => {

  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0
  }).format(amount)

}


// format date
const formatDate = (date) => {

  return new Date(date).toLocaleDateString("id-ID", {
    year: "numeric",
    month: "long",
    day: "numeric"
  })

}


// approve
const approveClaim = async () => {

  if (!confirm("Approve this claim?")) return

  await api.post("/claims/" + claim.value.id + "/approve")

  alert("Claim approved")

  router.push("/approval")

}


// reject
const rejectClaim = async () => {

  if (!confirm("Reject this claim?")) return

  await api.post("/claims/" + claim.value.id + "/reject")

  alert("Claim rejected")

  router.push("/approve")

}

onMounted(load)

</script>


<template>

<Navbar />

<div class="min-h-screen bg-gray-100 py-8">

<div class="max-w-4xl mx-auto px-6">

<!-- Loading -->

<div
v-if="loading"
class="bg-white p-6 rounded shadow text-center text-gray-500"
>
Loading claim detail...
</div>


<!-- Detail -->

<div v-else-if="claim">

<h2 class="text-2xl font-bold text-gray-800 mb-6">
Claim Approval Detail
</h2>


<!-- Claim Information -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Claim Information
</h3>

<div class="grid grid-cols-2 gap-4 text-sm">

<p class="text-gray-500">Title</p>
<p class="font-medium">{{ claim.title }}</p>

<p class="text-gray-500">Description</p>
<p class="font-medium">{{ claim.description }}</p>

<p class="text-gray-500">Amount</p>
<p class="font-medium">
{{ formatRupiah(claim.amount) }}
</p>

<p class="text-gray-500">Submitted Date</p>
<p class="font-medium">
{{ formatDate(claim.created_at) }}
</p>

<p class="text-gray-500">Status</p>

<p>

<span
class="px-3 py-1 text-xs rounded-full font-medium"
:class="{
'bg-yellow-100 text-yellow-700': claim.status === 'pending',
'bg-blue-100 text-blue-700': claim.status === 'verified',
'bg-green-100 text-green-700': claim.status === 'approved',
'bg-red-100 text-red-700': claim.status === 'rejected'
}"
>

{{ claim.status }}

</span>

</p>

</div>

</div>


<!-- User Information -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
User Information
</h3>

<div class="grid grid-cols-2 gap-4 text-sm">

<p class="text-gray-500">Name</p>
<p class="font-medium">{{ claim.user?.name }}</p>

<p class="text-gray-500">Email</p>
<p class="font-medium">{{ claim.user?.email }}</p>

</div>

</div>


<!-- Uploaded Files -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Uploaded Files
</h3>

<div v-if="claim.files.length === 0" class="text-gray-400">
No files uploaded
</div>

<div v-else class="space-y-2">

<a
v-for="file in claim.files"
:key="file.id"
:href="'http://localhost/insurance-claim/public/' + file.file_path"
target="_blank"
class="block text-blue-600 hover:underline"
>

📄 {{ file.file_path.split('/').pop() }}

</a>

</div>

</div>


<!-- Actions -->

<div class="flex justify-between items-center">

<button
@click="router.push('/approve')"
class="px-4 py-2 border rounded hover:bg-gray-100"
>
← Back to List
</button>

<div class="space-x-2">

<button
@click="rejectClaim"
class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded"
>
Reject
</button>

<button
@click="approveClaim"
class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded"
>
Approve
</button>

</div>

</div>

</div>

</div>

</div>

</template>