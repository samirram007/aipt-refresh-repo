export interface ForbiddenDetails {
  permissionCodes?: string[] | null
  pageName?: string | null
  attemptedPath?: string | null
}

/** Turn a raw permission code into a readable label. */
export function permissionLabel(code: string): string {
  return code
    .replace(/[._-]+/g, ' ')
    .replace(/\b\w/g, (char) => char.toUpperCase())
}
