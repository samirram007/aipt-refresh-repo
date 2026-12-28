export function erpErrorMessage(error: unknown, fallback: string): string {
  const response = (error as { response?: { data?: { message?: string; errors?: Record<string, string[]> } } })?.response;
  const data = response?.data;

  if (data?.errors) {
    const first = Object.values(data.errors).flat()[0];
    if (first) return first;
  }

  if (data?.message) return data.message;

  if (error instanceof Error && error.message) return error.message;

  return fallback;
}
