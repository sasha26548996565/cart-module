<script setup lang="ts">
import { vAutoAnimate } from '@formkit/auto-animate/vue'

import { FormField, FormItem, FormControl, FormMessage, FormDescription } from '@/components/ui/form'
import { Input } from '@/components/ui/input'

defineOptions({
  inheritAttrs: false,
})

const props = defineProps({
  name: {
    type: String,
    required: false,
    default: '',
  },
  type: String,
  placeholder: String,
  autocomplete: String,
  description: String,
})
</script>

<template>
  <FormField v-slot="{ componentField }" :name="props.name">
    <FormItem v-auto-animate>
      <FormControl>
        <Input
          :id="props.name"
          :type="props.type"
          :placeholder="props.placeholder"
          :autocomplete="props.autocomplete"
          v-bind="{ ...componentField, ...$attrs }"
        />
      </FormControl>
      <FormDescription v-if="description">
        {{ description }}
      </FormDescription>
      <FormMessage />
    </FormItem>
  </FormField>
</template>
