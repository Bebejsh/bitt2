<script setup>
const route = useRoute()
const { getUser, getUserPosts } = useApi()

const refreshToken = useState('postsRefreshToken', () => 0)

// nickname берем из адреса страницы
const nickname = computed(() => String(route.params.nickname || '').toLowerCase())

// загружаем данные пользователя
const {
  data: userData,
  pending: userPending,
  error: userError,
} = await useAsyncData(
  'profile-user',
  () => getUser(nickname.value),
  {
    watch: [nickname],
  },
)

// загружаем посты пользователя
const {
  data: postsData,
  pending: postsPending,
  error: postsError,
  refresh: refreshPosts,
} = await useAsyncData(
  'profile-posts',
  () => getUserPosts(nickname.value),
  {
    watch: [nickname],
  },
)

// если создали пост то обновляем список
watch(refreshToken, () => {
  refreshPosts()
})

// данные для шаблона
const user = computed(() => userData.value?.user || null)
const posts = computed(() => postsData.value?.posts || [])

// обновляем пользователя после подписки или отписки
const updateUser = (updatedUser) => {
  if (!userData.value) {
    return
  }

  // заменяем объект целиком чтобы кнопка сразу обновилась
  userData.value = {
    ...userData.value,
    user: updatedUser,
  }
}
</script>

<template>
  <div>
    <div v-if="userPending" class="state-message">
      Загружаем профиль...
    </div>

    <div v-else-if="userError" class="state-message error-text">
      Пользователь не найден
    </div>

    <template v-else-if="user">
      <ProfileInfo
        :user="user"
        @updated="updateUser"
      />

      <PostList
        :title="`Посты @${user.nickname}`"
        :posts="posts"
        :loading="postsPending"
        :error="postsError"
        empty-text="У пользователя пока нет постов и упоминаний"
      />
    </template>
  </div>
</template>
