import { FormContext } from 'vee-validate'
import { Ref, ref } from 'vue'

import { handleFormError } from '@/utils/errors.ts'

export function useFormRequest(form: FormContext, requestCallback: () => void): Promise<void, Ref> {
  const isLoading = ref(false)

  const handle = async (data: object): Promise<void> => {
    isLoading.value = true

    try {
      await requestCallback(data)
    } catch (err) {
      handleFormError(err, form)
    } finally {
      isLoading.value = false
    }
  }

  return { handle, isLoading }
}
