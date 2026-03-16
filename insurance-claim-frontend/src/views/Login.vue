<script setup>
import { ref } from "vue"
import api from "../api/axios"
import { useRouter } from "vue-router"

const email = ref("")
const password = ref("")
const router = useRouter()

const login = async () => {
  const res = await api.post("/login", {
    email: email.value,
    password: password.value
  })

  localStorage.setItem("token", res.data.token)
  localStorage.setItem("user", JSON.stringify(res.data.user))

  router.push("/")
}
</script>

<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">

      <!-- Title -->
      <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">
          Claim Management
        </h1>
        <p class="text-gray-500 text-sm mt-1">
          Login to your account
        </p>
      </div>

      <!-- Form -->
      <div class="space-y-5">

        <!-- Email -->
        <div>
          <label class="text-sm text-gray-600">Email</label>
          <input
            v-model="email"
            type="email"
            placeholder="Enter your email"
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <!-- Password -->
        <div>
          <label class="text-sm text-gray-600">Password</label>
          <input
            v-model="password"
            type="password"
            placeholder="Enter your password"
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <!-- Button -->
        <button
          @click="login"
          class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition"
        >
          Login
        </button>

      </div>

    </div>

  </div>
</template>