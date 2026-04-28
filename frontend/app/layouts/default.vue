<script setup>
const { getMe } = useApi()

// общий счетчик обновления постов
const refreshToken = useState('postsRefreshToken', () => 0)

// получаем текущего пользователя для шапки
const { data: meData } = await useAsyncData('me', () => getMe())

// когда пост создан просим страницы обновить списки
const handlePostCreated = () => {
  refreshToken.value++
}
</script>

<template>
  <div class="app-shell">
    <!-- шапка сайта -->
    <AppHeader :me="meData?.user" />

    <main class="main-layout">
      <!-- форма создания поста сверху на всех страницах -->
      <PostForm @created="handlePostCreated" />

      <!-- сюда nuxt вставляет текущую страницу -->
      <slot />
    </main>
  </div>
</template>
