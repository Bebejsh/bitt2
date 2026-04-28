export const useApi = () => {
  const config = useRuntimeConfig()

  // общий адрес backend api
  const apiBase = config.public.apiBase

  // общая функция для запросов
  const apiFetch = (path, options = {}) => {
    return $fetch(`${apiBase}${path}`, options)
  }

  return {
    // текущий пользователь для шапки
    getMe: () => apiFetch('/me'),

    // главная лента
    getFeed: () => apiFetch('/feed'),

    // создание поста
    createPost: (body) => apiFetch('/posts', {
      method: 'POST',
      body: {
        body,
      },
    }),

    // информация о пользователе
    getUser: (nickname) => apiFetch(`/users/${nickname}`),

    // посты пользователя
    getUserPosts: (nickname) => apiFetch(`/users/${nickname}/posts`),

    // посты по хэштегу
    getHashtagPosts: (tag) => apiFetch(`/hashtags/${tag}/posts`),

    // поиск пользователей и хэштегов
    search: (query) => apiFetch('/search', {
      query: {
        q: query,
      },
    }),

    // подписаться на пользователя
    followUser: (nickname) => apiFetch(`/users/${nickname}/follow`, {
      method: 'POST',
    }),

    // отписаться от пользователя
    unfollowUser: (nickname) => apiFetch(`/users/${nickname}/follow`, {
      method: 'DELETE',
    }),
  }
}
