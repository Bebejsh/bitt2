<script setup>
// событие отправляем наверх когда пост создан
const emit = defineEmits(['created'])

const { createPost } = useApi()

// текст нового поста
const body = ref('')

const isSubmitting = ref(false)
const errorMessage = ref('')

// лимит из задания
const maxLength = 280

// сколько символов осталось
const remaining = computed(() => maxLength - body.value.length)

// можно ли отправить форму
const canSubmit = computed(() => {
  return body.value.trim().length > 0
    && body.value.length <= maxLength
    && !isSubmitting.value
})

const submit = async () => {
  if (!canSubmit.value) {
    return
  }

  errorMessage.value = ''

  try {
    isSubmitting.value = true

    // отправляем пост на backend
    const response = await createPost(body.value.trim())

    // очищаем форму
    body.value = ''

    // говорим layout что пост создан
    emit('created', response.post)
  } catch (error) {
    errorMessage.value = error?.data?.message || 'Не получилось создать пост'
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <section class="post-form-card">
    <form @submit.prevent="submit">
      <textarea
        v-model="body"
        class="post-textarea"
        maxlength="280"
        placeholder="Что нового? Можно писать @nickname и #hashtag"
      />

      <div class="post-form-footer">
        <div
          class="counter"
          :class="{ danger: remaining < 0 || remaining <= 20 }"
        >
          Осталось символов: {{ remaining }}
        </div>

        <button
          class="primary-button"
          type="submit"
          :disabled="!canSubmit"
        >
          {{ isSubmitting ? 'Отправляем...' : 'Опубликовать' }}
        </button>
      </div>

      <div v-if="errorMessage" class="error-text">
        {{ errorMessage }}
      </div>
    </form>
  </section>
</template>
