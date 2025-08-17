import { AxiosError } from 'axios'
import { FormContext } from 'vee-validate'

import { toast } from '@/components/ui/toast'

function showErrorToast(message: string = 'Ошибка', description: string = 'Произошла неизвестная ошибка.'): void {
  toast({
    title: message,
    description: description,
    variant: 'destructive',
  })
}

function mapServerErrorsToFormErrors(errors: Record<string, string[]>): Record<string, string> {
  return Object.fromEntries(Object.entries(errors).map(([key, value]) => [key, value[0]]))
}

export function handleFormError(err: unknown, form: FormContext): void {
  if (err instanceof AxiosError) {
    const statusCode = err.response?.status
    const errorResponse = err.response?.data

    if (statusCode >= 500 && statusCode < 600) {
      showErrorToast('Ошибка сервера', 'Произошла ошибка на сервере. Пожалуйста, обратитесь к администратору.')
      return
    }

    if (errorResponse?.errors) {
      form.setErrors(mapServerErrorsToFormErrors(errorResponse.errors))
    } else {
      showErrorToast(null, errorResponse?.message)
    }
  } else {
    showErrorToast()
  }
}
