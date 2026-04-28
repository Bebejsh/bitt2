<script setup>
// список постов для главной профиля и хэштега
defineProps({
  title: {
    type: String,
    required: true,
  },
  posts: {
    type: Array,
    default: () => [],
  },
  loading: {
    type: Boolean,
    default: false,
  },
  error: {
    type: [Object, String, null],
    default: null,
  },
  emptyText: {
    type: String,
    default: 'Постов пока нет',
  },
})
</script>

<template>
  <section class="post-list-card">
    <!-- хедер списка это просто надпись -->
    <h1 class="post-list-title">
      {{ title }}
    </h1>

    <div v-if="loading" class="state-message">
      Загружаем посты...
    </div>

    <div v-else-if="error" class="state-message error-text">
      Не получилось загрузить посты
    </div>

    <div v-else-if="posts.length === 0" class="state-message">
      {{ emptyText }}
    </div>

    <div v-else class="post-list">
      <!-- одна карточка для каждого поста -->
      <PostCard
        v-for="post in posts"
        :key="post.id"
        :post="post"
      />
    </div>
  </section>
</template>
