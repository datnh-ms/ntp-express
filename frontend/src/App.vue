<script setup>
import { computed, onMounted, ref } from 'vue'

const apiBaseUrl = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'
const status = ref('loading')
const apiPayload = ref(null)
const errorMessage = ref('')

const statusLabel = computed(() => {
  if (status.value === 'online') return 'Online'
  if (status.value === 'offline') return 'Offline'
  return 'Checking'
})

async function refreshStatus() {
  status.value = 'loading'
  errorMessage.value = ''

  try {
    const response = await fetch(`${apiBaseUrl}/status`)

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`)
    }

    apiPayload.value = await response.json()
    status.value = 'online'
  } catch (error) {
    apiPayload.value = null
    errorMessage.value = error instanceof Error ? error.message : 'Unable to reach API'
    status.value = 'offline'
  }
}

onMounted(refreshStatus)
</script>

<template>
  <main class="shell">
    <header class="topbar">
      <div>
        <p class="eyebrow">NTP Express</p>
        <h1>Laravel API + Vue Client</h1>
      </div>
      <span class="environment">Local development</span>
    </header>

    <section class="status-grid" aria-label="Project status">
      <article class="panel status-panel">
        <div class="panel-heading">
          <div>
            <p class="label">Backend API</p>
            <h2>{{ statusLabel }}</h2>
          </div>
          <span class="status-dot" :class="status" aria-hidden="true"></span>
        </div>

        <p class="endpoint">{{ apiBaseUrl }}/status</p>

        <dl v-if="apiPayload" class="metadata">
          <div>
            <dt>App</dt>
            <dd>{{ apiPayload.app }}</dd>
          </div>
          <div>
            <dt>Status</dt>
            <dd>{{ apiPayload.status }}</dd>
          </div>
          <div>
            <dt>Time</dt>
            <dd>{{ apiPayload.timestamp }}</dd>
          </div>
        </dl>

        <p v-else class="message">
          {{ errorMessage || 'Waiting for the Laravel API response.' }}
        </p>

        <button type="button" @click="refreshStatus">Refresh</button>
      </article>

      <article class="panel stack-panel">
        <p class="label">Stack</p>
        <h2>Separated Frontend and Backend</h2>
        <div class="stack-list">
          <span>Laravel</span>
          <span>Vue 3</span>
          <span>MySQL</span>
          <span>Vite</span>
        </div>
      </article>
    </section>
  </main>
</template>
