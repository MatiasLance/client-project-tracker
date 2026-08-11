<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { ApiError, createProject, fetchProject, updateProject } from '@/api/projects'
import {
  emptyProjectForm,
  PROJECT_PRIORITIES,
  PROJECT_STATUSES,
  type ProjectFormData,
} from '@/types/project'

const props = defineProps<{
  id?: string
}>()

const route = useRoute()
const router = useRouter()

const form = reactive<ProjectFormData>(emptyProjectForm())
const fieldErrors = reactive<Record<string, string>>({})
const formError = ref('')
const loading = ref(false)
const saving = ref(false)

const projectId = computed(() => props.id || (route.params.id as string | undefined))
const isEdit = computed(() => Boolean(projectId.value))

function clearErrors() {
  formError.value = ''
  Object.keys(fieldErrors).forEach((key) => {
    delete fieldErrors[key]
  })
}

function applyServerErrors(errors: Record<string, string[]>) {
  Object.entries(errors).forEach(([key, messages]) => {
    fieldErrors[key] = messages[0] || 'Invalid value.'
  })
}

function validateLocally(): boolean {
  clearErrors()
  let valid = true

  if (!form.client_name.trim()) {
    fieldErrors.client_name = 'Client Name is required.'
    valid = false
  }

  if (!form.project_name.trim()) {
    fieldErrors.project_name = 'Project Name is required.'
    valid = false
  }

  if (!PROJECT_STATUSES.includes(form.status)) {
    fieldErrors.status = 'Status must be valid.'
    valid = false
  }

  if (!PROJECT_PRIORITIES.includes(form.priority)) {
    fieldErrors.priority = 'Priority must be valid.'
    valid = false
  }

  if (form.start_date && form.due_date && form.due_date < form.start_date) {
    fieldErrors.due_date = 'Due Date cannot be earlier than Start Date.'
    valid = false
  }

  return valid
}

function toDateInput(value: string | null | undefined) {
  return value ? value.slice(0, 10) : ''
}

async function loadProject() {
  if (!projectId.value) {
    return
  }

  loading.value = true
  formError.value = ''

  try {
    const project = await fetchProject(projectId.value)
    form.client_name = project.client_name
    form.project_name = project.project_name
    form.description = project.description || ''
    form.status = project.status
    form.priority = project.priority
    form.start_date = toDateInput(project.start_date)
    form.due_date = toDateInput(project.due_date)
  } catch (err) {
    formError.value = err instanceof ApiError ? err.message : 'Failed to load project.'
  } finally {
    loading.value = false
  }
}

async function onSubmit() {
  if (!validateLocally()) {
    return
  }

  saving.value = true
  formError.value = ''

  try {
    if (isEdit.value && projectId.value) {
      await updateProject(projectId.value, form)
    } else {
      await createProject(form)
    }

    await router.push('/')
  } catch (err) {
    if (err instanceof ApiError) {
      formError.value = err.message
      applyServerErrors(err.errors)
    } else {
      formError.value = 'Failed to save project.'
    }
  } finally {
    saving.value = false
  }
}

onMounted(() => {
  void loadProject()
})
</script>

<template>
  <section class="form-shell">
    <h1>{{ isEdit ? 'Edit Project' : 'Create Project' }}</h1>
    <p>
      {{
        isEdit
          ? 'Update client details, status, and delivery dates.'
          : 'Add a new client project with status, priority, and timeline.'
      }}
    </p>

    <div v-if="formError" class="alert alert-error">{{ formError }}</div>
    <div v-if="loading" class="loading-state">Loading project…</div>

    <form v-else class="form-panel" @submit.prevent="onSubmit">
      <div class="form-grid">
        <label class="field">
          <span>Client Name</span>
          <input v-model="form.client_name" type="text" required />
          <span v-if="fieldErrors.client_name" class="error-text">{{ fieldErrors.client_name }}</span>
        </label>

        <label class="field">
          <span>Project Name</span>
          <input v-model="form.project_name" type="text" required />
          <span v-if="fieldErrors.project_name" class="error-text">{{ fieldErrors.project_name }}</span>
        </label>

        <label class="field full">
          <span>Description</span>
          <textarea v-model="form.description" rows="4" />
          <span v-if="fieldErrors.description" class="error-text">{{ fieldErrors.description }}</span>
        </label>

        <label class="field">
          <span>Status</span>
          <select v-model="form.status" required>
            <option v-for="status in PROJECT_STATUSES" :key="status" :value="status">
              {{ status }}
            </option>
          </select>
          <span v-if="fieldErrors.status" class="error-text">{{ fieldErrors.status }}</span>
        </label>

        <label class="field">
          <span>Priority</span>
          <select v-model="form.priority" required>
            <option v-for="priority in PROJECT_PRIORITIES" :key="priority" :value="priority">
              {{ priority }}
            </option>
          </select>
          <span v-if="fieldErrors.priority" class="error-text">{{ fieldErrors.priority }}</span>
        </label>

        <label class="field">
          <span>Start Date</span>
          <input v-model="form.start_date" type="date" />
          <span v-if="fieldErrors.start_date" class="error-text">{{ fieldErrors.start_date }}</span>
        </label>

        <label class="field">
          <span>Due Date</span>
          <input v-model="form.due_date" type="date" />
          <span v-if="fieldErrors.due_date" class="error-text">{{ fieldErrors.due_date }}</span>
        </label>
      </div>

      <div class="form-actions">
        <RouterLink class="btn btn-secondary" to="/">Cancel</RouterLink>
        <button class="btn btn-primary" type="submit" :disabled="saving">
          {{ saving ? 'Saving…' : isEdit ? 'Save Changes' : 'Create Project' }}
        </button>
      </div>
    </form>
  </section>
</template>
