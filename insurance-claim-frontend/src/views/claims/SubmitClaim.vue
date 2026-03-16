<script setup>

import { ref } from "vue"
import api from "../../api/axios"
import { useRouter } from "vue-router"
import Navbar from "../../components/Navbar.vue"

const router = useRouter()

const title = ref("")
const description = ref("")
const amount = ref("")

const submit = async () => {

try{

await api.post("/claims",{
title:title.value,
description:description.value,
amount:amount.value
})

alert("Claim submitted")

router.push("/my-claims")

}catch(e){

console.log(e)

alert("Submit gagal")

}

}

</script>

<template>

<Navbar />

<div class="min-h-screen bg-gray-100 py-10">

<div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-8">

<h2 class="text-2xl font-bold mb-6">
Submit Claim
</h2>

<!-- Title -->

<div class="mb-4">

<label class="block text-sm text-gray-600 mb-1">
Title
</label>

<input
v-model="title"
placeholder="Claim title"
class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
/>

</div>

<!-- Description -->

<div class="mb-4">

<label class="block text-sm text-gray-600 mb-1">
Description
</label>

<textarea
v-model="description"
placeholder="Describe your claim"
rows="4"
class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
></textarea>

</div>

<!-- Amount -->

<div class="mb-6">

<label class="block text-sm text-gray-600 mb-1">
Amount
</label>

<input
v-model="amount"
type="number"
placeholder="Claim amount"
class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
/>

</div>

<!-- Button -->

<div class="flex justify-end">

<button
@click="submit"
class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition"
>

Submit Claim

</button>

</div>

</div>

</div>

</template>