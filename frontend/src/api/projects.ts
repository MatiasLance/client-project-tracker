import type { Project, ProjectFilters, ProjectFormData } from '@/types/project'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || ''

type ApiErrorPayload = {
  message?: string
  errors?: Record<string, string[]>
}

export class ApiError extends Error {
  status: number
  errors: Record<string, string[]>

  constructor(status: number, message: string, errors: Record<string, string[]> = {}) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.errors = errors
  }
}

async function request<T>(path: string, options: RequestInit = {}): Promise<T> {
  const response = await fetch(`${API_BASE_URL}${path}`, {
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  })

  if (response.status === 204) {
    return undefined as T
  }

  const payload = (await response.json().catch(() => ({}))) as ApiErrorPayload & { data?: T; message?: string }

  if (!response.ok) {
    throw new ApiError(
      response.status,
      payload.message || 'Something went wrong.',
      payload.errors || {},
    )
  }

  return (payload.data ?? payload) as T
}

function toQuery(filters: ProjectFilters = {}): string {
  const params = new URLSearchParams()

  Object.entries(filters).forEach(([key, value]) => {
    if (value) {
      params.set(key, value)
    }
  })

  const query = params.toString()
  return query ? `?${query}` : ''
}

export function fetchProjects(filters: ProjectFilters = {}) {
  return request<Project[]>(`/projects${toQuery(filters)}`)
}

export function fetchProject(id: number | string) {
  return request<Project>(`/projects/${id}`)
}

export function createProject(data: ProjectFormData) {
  return request<Project>('/projects', {
    method: 'POST',
    body: JSON.stringify(normalizePayload(data)),
  })
}

export function updateProject(id: number | string, data: ProjectFormData) {
  return request<Project>(`/projects/${id}`, {
    method: 'PUT',
    body: JSON.stringify(normalizePayload(data)),
  })
}

export function deleteProject(id: number | string) {
  return request<{ message: string }>(`/projects/${id}`, {
    method: 'DELETE',
  })
}

function normalizePayload(data: ProjectFormData) {
  return {
    ...data,
    description: data.description || null,
    start_date: data.start_date || null,
    due_date: data.due_date || null,
  }
}
