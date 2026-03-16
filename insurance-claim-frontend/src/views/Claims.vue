<script setup>

import { ref,onMounted } from "vue"
import api from "../api/axios"

const claims = ref([])

const loadClaims = async () => {

    const res = await api.get("/claims")

    claims.value = res.data

}

onMounted(() => {

    loadClaims()

})

</script>

<template>

<div>

<h2>Claims</h2>

<div v-for="claim in claims" :key="claim.id">

<router-link :to="'/claims/'+claim.id">

{{ claim.title }} - {{ claim.status }}

</router-link>

</div>

</div>

</template>