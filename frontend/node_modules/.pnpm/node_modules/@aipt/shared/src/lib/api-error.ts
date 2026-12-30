interface ApiErrorShape {
  response?: {
    data?: {
      message?: string
      error?: unknown
      errors?: Record<string, string[] | string>
    }
  }
  message?: string
}

export function getApiErrorMessage(err: unknown, fallback = 'Request failed'): string {
  const apiErr = err as ApiErrorShape
  const data = apiErr?.response?.data

  if (data?.errors && typeof data.errors === 'object') {
    const first = Object.values(data.errors)[0]
    if (Array.isArray(first) && first.length > 0) return String(first[0])
    if (typeof first === 'string' && first) return first
  }

  if (typeof data?.error === 'string' && data.error) return data.error

  return data?.message ?? apiErr?.message ?? fallback
}
