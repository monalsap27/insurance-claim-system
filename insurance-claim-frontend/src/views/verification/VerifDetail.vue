<script setup>
import { ref, onMounted } from "vue"
import { useRoute, useRouter } from "vue-router"
import api from "../../api/axios"
import Navbar from "@/components/Navbar.vue"

const route = useRoute()
const router = useRouter()

const claim = ref(null)
const loading = ref(false)
const error = ref(null)

const loadClaim = async () => {

  loading.value = true
  error.value = null

  try {

    const res = await api.get("/claims/" + route.params.id)
    claim.value = res.data

  } catch (err) {

    console.error(err)
    error.value = "Failed to load claim"

  } finally {

    loading.value = false

  }

}

const verifyClaim = async () => {

  if(!confirm("Verify this claim?")) return

  try {

    await api.post("/claims/" + claim.value.id + "/verify")

    alert("Claim verified!")

    router.replace("/verification")

  } catch (err) {

    console.error(err)
    alert("Failed to verify claim")

  }

}

const rejectClaim = async () => {

  if(!confirm("Reject this claim?")) return

  try {

    await api.post("/claims/" + claim.value.id + "/reject-verification")

    alert("Claim rejected!")

    router.push("/verification")

  } catch (err) {

    console.error(err)
    alert("Failed to reject claim")

  }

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

<div class="max-w-5xl mx-auto px-6">

<!-- Loading -->

<div v-if="loading" class="text-center text-gray-500">
Loading claim...
</div>

<!-- Error -->

<div v-else-if="error" class="text-center text-red-500">
{{ error }}
</div>

<!-- Content -->

<div v-else-if="claim">

<h2 class="text-2xl font-bold text-gray-800 mb-6">
Claim Verification Detail
</h2>


<!-- Claim Info -->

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
class="inline-block mt-1 px-3 py-1 text-xs rounded-full font-medium"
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
<p class="font-bold text-lg text-green-600">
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


<!-- User Info -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
User Information
</h3>

<div class="grid grid-cols-2 gap-6 text-sm">

<div>
<p class="text-gray-500">Name</p>
<p class="font-medium">{{ claim.user?.name }}</p>
</div>

<div>
<p class="text-gray-500">Email</p>
<p class="font-medium">{{ claim.user?.email }}</p>
</div>

</div>

</div>


<!-- Files -->

<div class="bg-white shadow rounded-lg p-6 mb-6">

<h3 class="text-lg font-semibold mb-4 text-gray-700">
Claim Files
</h3>

<div v-if="claim.files.length === 0" class="text-gray-400">
No files uploaded
</div>

<table v-else class="w-full text-left">

<thead class="bg-gray-50 text-gray-600 text-sm">

<tr>
<th class="p-3">File</th>
<th class="p-3">Action</th>
</tr>

</thead>

<tbody>

<tr
v-for="file in claim.files"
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
class="text-blue-600 hover:text-blue-800 font-medium"
>
View File
</a>

</td>

</tr>

</tbody>

</table>

</div>


<!-- Actions -->

<div class="flex justify-between items-center">

<button
@click="router.back()"
class="px-4 py-2 border rounded hover:bg-gray-100"
>
← Back
</button>

<div class="space-x-3">

<button
@click="rejectClaim"
class="bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700 transition"
>
Reject
</button>

<button
@click="verifyClaim"
class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition"
>
Verify Claim
</button>

</div>

</div>

</div>

<div v-else class="text-center text-gray-500">
Claim not found
</div>

</div>

</div>

</template>