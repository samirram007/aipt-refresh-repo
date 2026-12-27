interface ImportMetaEnv {
  readonly VITE_API_BASE_URL?: string
  [key: string]: string | number | boolean | undefined
}

interface ImportMeta {
  readonly env: ImportMetaEnv
  readonly typeof: any
}