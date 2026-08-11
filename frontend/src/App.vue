<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <div class="topbar-inner">
        <RouterLink to="/" class="brand">
          <span class="brand-mark" aria-hidden="true"></span>
          <span class="brand-copy">
            <strong>PageOne Tracker</strong>
            <small>Client Project Tracker</small>
          </span>
        </RouterLink>

        <nav class="topnav">
          <RouterLink to="/">Projects</RouterLink>
          <RouterLink class="btn btn-primary" to="/projects/new">New Project</RouterLink>
        </nav>
      </div>
    </header>

    <main class="page">
      <RouterView />
    </main>
  </div>
</template>
