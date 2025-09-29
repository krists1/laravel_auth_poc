<script setup lang="ts">
import {Form, Head, Link} from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import AuthBase from '@/layouts/AuthLayout.vue'
import { onMounted, ref } from 'vue'

defineProps<{
    state: string
    client_id: string
    auth_token: string
    csrf_token: string
}>()

const formRef = ref<HTMLFormElement>()
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

</script>

<template>
    <AuthBase title="Authorize Application" description="Approve access for this application">
      <Head title="Authorize" />
      <form
          action="/oauth/authorize"
          method="post"
          class="flex flex-col gap-6"
      >
        <input type="hidden" name="_token" :value="csrf_token" />
        <input type="hidden" name="state" :value="state" />
        <input type="hidden" name="client_id" :value="client_id" />
        <input type="hidden" name="auth_token" :value="auth_token" />
        <Button type="submit">Approve</Button>
      </form>

      <form
          action="/oauth/authorize"
          method="post"
          class="flex flex-col gap-6 mt-4"
      >
        <input type="hidden" name="_token" :value="csrf_token" />
        <input type="hidden" name="state" :value="state" />
        <input type="hidden" name="client_id" :value="client_id" />
        <input type="hidden" name="auth_token" :value="auth_token" />
        <Button type="submit" variant="outline">Deny</Button>
      </form>
    </AuthBase>
</template>
