<script setup>
// данные текущего пользователя приходят из layout
defineProps({
  me: {
    type: Object,
    default: null,
  },
})
</script>

<template>
  <header class="app-header">
    <div class="header-inner">
      <!-- ссылка на главную -->
      <NuxtLink to="/" class="logo">
        Bitter
      </NuxtLink>

      <!-- поиск пользователей и хэштегов -->
      <SearchBox />

      <!-- текущий пользователь вынесен в шапку -->
      <div v-if="me" class="current-user">
        <span class="current-user-label">Вы вошли как</span>
        <NuxtLink :to="`/${me.nickname}`" class="current-user-link">
          @{{ me.nickname }}
        </NuxtLink>
      </div>
    </div>
  </header>
</template>
