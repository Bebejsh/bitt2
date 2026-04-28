<script setup>
const props = defineProps({
  post: {
    type: Object,
    required: true,
  },
})

// приводим дату к обычному виду
const createdAtText = computed(() => {
  if (!props.post.created_at) {
    return ''
  }

  return new Intl.DateTimeFormat('ru-RU', {
    dateStyle: 'short',
    timeStyle: 'short',
  }).format(new Date(props.post.created_at))
})

// разбиваем текст на обычный текст ссылки @ и ссылки #
const parts = computed(() => {
  const text = props.post.body || ''

  // ищем @nickname и #hashtag в тексте
  const regex = /(@[A-Za-z0-9_]+|#[\p{L}\p{N}_]+)/gu
  const result = []
  let lastIndex = 0

  for (const match of text.matchAll(regex)) {
    // добавляем обычный текст до найденного слова
    if (match.index > lastIndex) {
      result.push({
        type: 'text',
        value: text.slice(lastIndex, match.index),
      })
    }

    const value = match[0]

    // ссылка на профиль
    if (value.startsWith('@')) {
      result.push({
        type: 'mention',
        value,
        to: `/${value.slice(1)}`,
      })
    } else {
      // ссылка на страницу хэштега
      result.push({
        type: 'hashtag',
        value,
        to: `/hash/${value.slice(1)}`,
      })
    }

    lastIndex = match.index + value.length
  }

  // добавляем остаток текста после последней ссылки
  if (lastIndex < text.length) {
    result.push({
      type: 'text',
      value: text.slice(lastIndex),
    })
  }

  return result
})
</script>

<template>
  <article class="post-card">
    <div class="post-card-header">
      <NuxtLink :to="`/${post.author.nickname}`" class="author-name">
        {{ post.author.name }}
      </NuxtLink>

      <NuxtLink :to="`/${post.author.nickname}`" class="author-nickname">
        @{{ post.author.nickname }}
      </NuxtLink>

      <span class="post-date">
        {{ createdAtText }}
      </span>
    </div>

    <p class="post-body">
      <template
        v-for="(part, index) in parts"
        :key="index"
      >
        <NuxtLink
          v-if="part.type !== 'text'"
          :to="part.to"
          class="post-link"
        >
          {{ part.value }}
        </NuxtLink>

        <span v-else>{{ part.value }}</span>
      </template>
    </p>
  </article>
</template>
