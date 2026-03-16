<script setup>

import { ref } from "vue"
import { useRouter } from "vue-router"
import Navbar from "../components/Navbar.vue"

const router = useRouter()

const user = JSON.parse(localStorage.getItem("user"))

const logout = () => {
  localStorage.removeItem("token")
  localStorage.removeItem("user")
  router.push("/login")
}
</script>

<template>

    
    <div class="min-h-screen bg-gray-100">
    <Navbar />

  <!-- Navbar -->
  <!-- <div class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-xl font-bold text-gray-700">
        Insurance Claim System
      </h1>

      <button
        @click="logout"
        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition"
      >
        Logout
      </button>
    </div>
  </div> -->

  <!-- Content -->
  <div class="max-w-6xl mx-auto p-6">

    <!-- Welcome Card -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Welcome, {{ user.name }}
      </h2>

      <p class="text-gray-500">
        Role : 
        <span class="font-semibold text-blue-600">
          {{ user.role }}
        </span>
      </p>

    </div>

    <!-- Menu Cards -->
    <div class="grid md:grid-cols-3 gap-6">

      <!-- USER -->
      <template v-if="user.role === 'user'">

        <router-link
          to="/submit-claim"
          class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition"
        >
          <h3 class="text-lg font-bold text-gray-700 mb-2">
            Submit Claim
          </h3>

          <p class="text-gray-500 text-sm">
            Submit a new insurance claim.
          </p>
        </router-link>

        <router-link
          to="/my-claims"
          class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition"
        >
          <h3 class="text-lg font-bold text-gray-700 mb-2">
            My Claims
          </h3>

          <p class="text-gray-500 text-sm">
            View your submitted claims.
          </p>
        </router-link>

      </template>

      <!-- VERIFIER -->
      <template v-if="user.role === 'verifier'">

        <router-link
          to="/verification"
          class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition"
        >
          <h3 class="text-lg font-bold text-gray-700 mb-2">
            Verification List
          </h3>

          <p class="text-gray-500 text-sm">
            Verify incoming claims from users.
          </p>
        </router-link>

      </template>

      <!-- APPROVER -->
      <template v-if="user.role === 'approver'">

        <router-link
          to="/approval"
          class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition"
        >
          <h3 class="text-lg font-bold text-gray-700 mb-2">
            Approval List
          </h3>

          <p class="text-gray-500 text-sm">
            Approve or reject verified claims.
          </p>
        </router-link>

      </template>

    </div>

  </div>

</div>

</template>