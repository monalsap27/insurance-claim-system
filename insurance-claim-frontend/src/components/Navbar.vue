<script setup>

import { useRouter, useRoute } from "vue-router"

const router = useRouter()
const route = useRoute()

const user = JSON.parse(localStorage.getItem("user"))

const logout = () => {

  localStorage.removeItem("token")
  localStorage.removeItem("user")

  router.push("/login")

}

</script>

<template>

<div class="bg-white shadow">

  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <div class="text-xl font-bold text-gray-700">
      Claim System
    </div>

    <!-- Menu -->
    <div class="flex items-center gap-6">

      <router-link
        to="/"
        class="text-gray-600 hover:text-blue-600"
        :class="{ 'text-blue-600 font-semibold': route.path === '/' }"
      >
        Dashboard
      </router-link>

      <!-- USER -->

      <template v-if="user.role === 'user'">

        <router-link
          to="/submit-claim"
          class="text-gray-600 hover:text-blue-600"
        >
          Submit Claim
        </router-link>

        <router-link
          to="/my-claims"
          class="text-gray-600 hover:text-blue-600"
        >
          My Claims
        </router-link>

      </template>

      <!-- VERIFIER -->

      <template v-if="user.role === 'verifier'">

        <router-link
          to="/verification"
          class="text-gray-600 hover:text-blue-600"
        >
          Verification
        </router-link>

      </template>

      <!-- APPROVER -->

      <template v-if="user.role === 'approver'">

        <router-link
          to="/approval"
          class="text-gray-600 hover:text-blue-600"
        >
          Approval
        </router-link>

      </template>

      <!-- User Info -->

      <div class="text-sm text-gray-500">
        {{ user.name }}
      </div>

      <!-- Logout -->

      <button
        @click="logout"
        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
      >
        Logout
      </button>

    </div>

  </div>

</div>

</template>