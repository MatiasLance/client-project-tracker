export type ProjectStatus = 'Planning' | 'In Progress' | 'On Hold' | 'Completed'
export type ProjectPriority = 'Low' | 'Medium' | 'High'

export interface Project {
  id: number
  client_name: string
  project_name: string
  description: string | null
  status: ProjectStatus
  priority: ProjectPriority
  start_date: string | null
  due_date: string | null
  created_at?: string
  updated_at?: string
}

export interface ProjectFormData {
  client_name: string
  project_name: string
  description: string
  status: ProjectStatus
  priority: ProjectPriority
  start_date: string
  due_date: string
}

export interface ProjectFilters {
  search?: string
  status?: string
  priority?: string
  sort_by?: string
  sort_dir?: 'asc' | 'desc'
}

export const PROJECT_STATUSES: ProjectStatus[] = [
  'Planning',
  'In Progress',
  'On Hold',
  'Completed',
]

export const PROJECT_PRIORITIES: ProjectPriority[] = ['Low', 'Medium', 'High']

export function emptyProjectForm(): ProjectFormData {
  return {
    client_name: '',
    project_name: '',
    description: '',
    status: 'Planning',
    priority: 'Medium',
    start_date: '',
    due_date: '',
  }
}
