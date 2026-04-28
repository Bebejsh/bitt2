<script setup>
const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
})

// говорим странице что данные пользователя изменились
const emit = defineEmits(['updated'])

const { followUser, unfollowUser } = useApi()

const isLoading = ref(false)
const errorMessage = ref('')

// подписка на пользователя
const follow = async () => {
  errorMessage.value = ''

  try {
    isLoading.value = true

    const response = await followUser(props.user.nickname)

    // обновляем кнопку
    emit('updated', response.user)
  } catch (error) {
    errorMessage.value = error?.data?.message || 'Не получилось подписаться'
  } finally {
    isLoading.value = false
  }
}

// отписка от пользователя
const unfollow = async () => {
  errorMessage.value = ''

  try {
    isLoading.value = true

    const response = await unfollowUser(props.user.nickname)

    // обновляем кнопку без f5
    emit('updated', response.user)
  } catch (error) {
    errorMessage.value = error?.data?.message || 'Не получилось отписаться'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <section class="profile-card">
    <div class="profile-top">
      <div class="profile-avatar">
        {{ user.name.slice(0, 1).toUpperCase() }}
      </div>

      <div class="profile-main">
        <h1 class="profile-name">
          {{ user.name }}
        </h1>

        <div class="profile-nickname">
          @{{ user.nickname }}
        </div>
      </div>

      <div v-if="!user.is_me" class="profile-actions">
        <button
          v-if="!user.is_followed_by_current_user"
          class="primary-button"
          type="button"
          :disabled="isLoading"
          @click="follow"
        >
          Подписаться
        </button>

        <button
          v-else
          class="secondary-button"
          type="button"
          :disabled="isLoading"
          @click="unfollow"
        >
          Отписаться
        </button>
      </div>

      <div v-else class="profile-me-badge">
        Это вы
      </div>
    </div>

    <p class="profile-bio">
      {{ user.bio || 'Описание профиля пока не заполнено.' }}
    </p>

    <div class="profile-stats">
      <div>
        <strong>{{ user.posts_count }}</strong>
        <span>постов</span>
      </div>

      <div>
        <strong>{{ user.followers_count }}</strong>
        <span>подписчиков</span>
      </div>

      <div>
        <strong>{{ user.following_count }}</strong>
        <span>подписок</span>
      </div>
    </div>

    <div v-if="errorMessage" class="error-text">
      {{ errorMessage }}
    </div>
  </section>
</template>
