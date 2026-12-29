import { Link } from '@tanstack/react-router'
import { LoginForm } from '@/features/auth/components/login-form'

export function LoginPage() {
  return (
    <div className="rounded-xl border border-border bg-card p-8 shadow-sm">
      <h1 className="text-2xl font-semibold text-foreground">Login</h1>
      <p className="mt-1 mb-6 text-sm text-muted-foreground">
        Sign in to manage your tenant companies.
      </p>
      <LoginForm />
      <p className="mt-4 text-sm text-muted-foreground">
        <Link to="/register" className="text-primary underline underline-offset-4">
          Don't have an account? Register
        </Link>
      </p>
    </div>
  )
}
