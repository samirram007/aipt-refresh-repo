import { Link } from '@tanstack/react-router'
import { RegisterForm } from '@/features/auth/components/register-form'

export function RegisterPage() {
  return (
    <div className="rounded-xl border border-border bg-card p-8 shadow-sm">
      <h1 className="text-2xl font-semibold text-foreground">Create your account</h1>
      <p className="mt-1 mb-6 text-sm text-muted-foreground">
        Enter your name, email and password. Next, you can create your company.
      </p>
      <RegisterForm />
      <p className="mt-4 text-sm text-muted-foreground">
        <Link to="/login" className="text-primary underline hover:underline-offset-4">
          Already have an account? Login
        </Link>
      </p>
    </div>
  )
}
