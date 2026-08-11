<script setup lang="ts">
import { onMounted, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'
import { ApiError, deleteProject, fetchProjects } from '@/api/projects'
import {
  PROJECT_PRIORITIES,
  PROJECT_STATUSES,
  type Project,
  type ProjectFilters,
} from '@/types/project'

const projects = ref<Project[]>([])
const loading = ref(true)
const error = ref('')
const success = ref('')
const deletingId = ref<number | null>(null)

const filters = reactive<ProjectFilters>({
  search: '',
  status: '',
  priority: '',
  sort_by: 'created_at',
  sort_dir: 'desc',
})

let debounceTimer: ReturnType<typeof setTimeout> | undefined

async function loadProjects() {
  loading.value = true
  error.value = ''

  try {
    projects.value = await fetchProjects({ ...filters })
  } catch (err) {
    error.value = err instanceof ApiError ? err.message : 'Failed to load projects.'
  } finally {
    loading.value = false
  }
}

async function onDelete(project: Project) {
  const confirmed = window.confirm(
    `Delete "${project.project_name}" for ${project.client_name}? This cannot be undone.`,
  )

  if (!confirmed) {
    return
  }

  deletingId.value = project.id
  error.value = ''
  success.value = ''

  try {
    await deleteProject(project.id)
    projects.value = projects.value.filter((item) => item.id !== project.id)
    success.value = 'Project deleted successfully.'
  } catch (err) {
    error.value = err instanceof ApiError ? err.message : 'Failed to delete project.'
  } finally {
    deletingId.value = null
  }
}

function statusClass(status: string) {
  return `badge badge-status-${status.toLowerCase().replace(/\s+/g, '-')}`
}

function priorityClass(priority: string) {
  return `badge badge-priority-${priority.toLowerCase()}`
}

function formatDate(value: string | null) {
  if (!value) {
    return '—'
  }

  const normalized = value.includes('T') ? value : `${value}T00:00:00`

  return new Date(normalized).toLocaleDateString(undefined, {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

watch(
  filters,
  () => {
    clearTimeout(debounceTimer)
    debounceTimer = setTimeout(() => {
      void loadProjects()
    }, 250)
  },
  { deep: true },
)

onMounted(() => {
  void loadProjects()
})
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1>Projects</h1>
        <p>Track client work, priorities, and delivery dates in one place.</p>
      </div>
      <RouterLink class="btn btn-primary" to="/projects/new">Create Project</RouterLink>
    </div>

    <div v-if="error" class="alert alert-error">{{ error }}</div>
    <div v-if="success" class="alert alert-success">{{ success }}</div>

    <div class="toolbar">
      <label class="field">
        <span>Search</span>
        <input v-model="filters.search" type="search" placeholder="Client, project, or description" />
      </label>

      <label class="field">
        <span>Status</span>
        <select v-model="filters.status">
          <option value="">All statuses</option>
          <option v-for="status in PROJECT_STATUSES" :key="status" :value="status">
            {{ status }}
          </option>
        </select>
      </label>

      <label class="field">
        <span>Priority</span>
        <select v-model="filters.priority">
          <option value="">All priorities</option>
          <option v-for="priority in PROJECT_PRIORITIES" :key="priority" :value="priority">
            {{ priority }}
          </option>
        </select>
      </label>

      <label class="field">
        <span>Sort</span>
        <select v-model="filters.sort_by">
          <option value="created_at">Newest</option>
          <option value="due_date">Due date</option>
          <option value="client_name">Client name</option>
          <option value="project_name">Project name</option>
          <option value="priority">Priority</option>
          <option value="status">Status</option>
        </select>
      </label>
    </div>

    <div v-if="loading" class="loading-state">Loading projects…</div>

    <div v-else-if="projects.length === 0" class="empty-state">
      No projects match your filters. Create one to get started.
    </div>

    <div v-else class="project-grid">
      <article v-for="project in projects" :key="project.id" class="project-row">
        <div class="project-main">
          <h2>{{ project.project_name }}</h2>
          <p>{{ project.client_name }}</p>
          <p v-if="project.description" class="meta">{{ project.description }}</p>
        </div>

        <div class="project-meta">
          <span :class="statusClass(project.status)">{{ project.status }}</span>
          <span :class="priorityClass(project.priority)">{{ project.priority }}</span>
        </div>

        <div class="project-dates">
          <div>Start: {{ formatDate(project.start_date) }}</div>
          <div>Due: {{ formatDate(project.due_date) }}</div>
        </div>

        <div class="project-actions">
          <RouterLink class="btn btn-secondary" :to="`/projects/${project.id}/edit`">
            Edit
          </RouterLink>
          <button
            class="btn btn-danger"
            type="button"
            :disabled="deletingId === project.id"
            @click="onDelete(project)"
          >
            {{ deletingId === project.id ? 'Deleting…' : 'Delete' }}
          </button>
        </div>
      </article>
    </div>
  </section>
</template>
