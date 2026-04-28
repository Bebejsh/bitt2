<script setup>
const route = useRoute()
const { getHashtagPosts } = useApi()

const refreshToken = useState('postsRefreshToken', () => 0)

// tag берем из адреса страницы
const tag = computed(() => String(route.params.tag || '').toLowerCase())

// загружаем посты по хэштегу
const {
  data,
  pending,
  error,
  refresh,
} = await useAsyncData(
  'hashtag-posts',
  () => getHashtagPosts(tag.value),
  {
    watch: [tag],
  },
)

// если создали пост то обновляем страницу хэштега
watch(refreshToken, () => {
  refresh()
})

// данные для списка
const posts = computed(() => data.value?.posts || [])
const title = computed(() => data.value?.title || `#${tag.value}`)
</script>

<template>
  <PostList
    :title="title"
    :posts="posts"
    :loading="pending"
    :error="error"
    empty-text="По этому хэштегу пока нет постов"
  />
</template>
