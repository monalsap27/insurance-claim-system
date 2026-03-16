<script setup>

import {onMounted,ref} from 'vue'
import api from '../services/api'

const claims = ref([])

const getClaims = async () => {

    const res = await api.get('/claims')

    claims.value = res.data
}

onMounted(()=>{
    getClaims()
})

</script>

<template>

<h2>Claims</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Status</th>
<th>User</th>
</tr>

<tr v-for="claim in claims" :key="claim.id">

<td>{{claim.id}}</td>

<td>{{claim.status}}</td>

<td>{{claim.user.name}}</td>

</tr>

</table>

</template>