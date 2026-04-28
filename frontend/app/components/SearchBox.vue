<script setup>
const { search } = useApi()

// строка поиска
const query = ref('')

// результат поиска
const results = ref(null)

const isLoading = ref(false)
const errorMessage = ref('')

// строка без пробелов по краям
const cleanQuery = computed(() => query.value.trim())

const submit = async () => {
  errorMessage.value = ''
  results.value = null

  // пустую строку не ищем
  if (!cleanQuery.value) {
    return
  }

  // если ввели @valera сразу идем в профиль
  if (cleanQuery.value.startsWith('@')) {
    await navigateTo(`/${cleanQuery.value.slice(1)}`)
    query.value = ''
    return
  }

  // если ввели #laravel сразу идем на хэштег
  if (cleanQuery.value.startsWith('#')) {
    await navigateTo(`/hash/${cleanQuery.value.slice(1)}`)
    query.value = ''
    return
  }

  try {
    isLoading.value = true

    // обычный поиск по api
    results.value = await search(cleanQuery.value)
  } catch (error) {
    errorMessage.value = 'Не получилось выполнить поиск'
  } finally {
    isLoading.value = false
  }
}

// закрываем список после клика
const closeResults = () => {
  results.value = null
}
</script>

<template>
  <div class="search-box">
    <form class="search-form" @submit.prevent="submit">
      <input
        v-model="query"
        class="search-input"
        type="text"
        placeholder="Поиск: @valera или #laravel"
      >

      <button class="search-button" type="submit">
        Найти
      </button>
    </form>

    <div v-if="results || isLoading || errorMessage" class="search-results">
      <div v-if="isLoading" class="muted">
        Ищем...
      </div>

      <div v-else-if="errorMessage" class="error-text">
        {{ errorMessage }}
      </div>

      <template v-else>
        <div class="search-section">
          <div class="search-title">
            Пользователи
          </div>

          <NuxtLink
            v-for="user in results.users"
            :key="user.id"
            :to="`/${user.nickname}`"
            class="search-result-item"
            @click="closeResults"
          >
            <strong>{{ user.name }}</strong>
            <span>@{{ user.nickname }}</span>
          </NuxtLink>

          <div v-if="results.users.length === 0" class="muted">
            Пользователей не найдено
          </div>
        </div>

        <div class="search-section">
          <div class="search-title">
            Хэштеги
          </div>

          <NuxtLink
            v-for="hashtag in results.hashtags"
            :key="hashtag.id"
            :to="`/hash/${hashtag.name}`"
            class="search-result-item"
            @click="closeResults"
          >
            #{{ hashtag.name }}
          </NuxtLink>

          <div v-if="results.hashtags.length === 0" class="muted">
            Хэштегов не найдено
          </div>
        </div>
      </template>
    </div>
  </div>
</template>
