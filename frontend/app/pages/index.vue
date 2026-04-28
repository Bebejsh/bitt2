<script setup>
const { getFeed } = useApi()

// этот счетчик меняется когда создается новый пост
const refreshToken = useState('postsRefreshToken', () => 0)

// загружаем главную ленту
const {
  data,
  pending,
  error,
  refresh,
} = await useAsyncData('feed', () => getFeed())

// если создали пост то обновляем ленту
watch(refreshToken, () => {
  refresh()
})

// данные для компонента списка
const posts = computed(() => data.value?.posts || [])
const title = computed(() => data.value?.title || 'Главная лента')
</script>

<template>
  <PostList
    :title="title"
    :posts="posts"
    :loading="pending"
    :error="error"
  />
</template>
