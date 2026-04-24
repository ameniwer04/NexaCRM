<template>
  <div class="notif-wrapper" ref="wrapper">
    <button class="notif-btn" @click="togglePanel">
      🔔
      <span v-if="unreadCount > 0" class="notif-badge">
        {{ unreadCount > 9 ? '9+' : unreadCount }}
      </span>
    </button>

    <Transition name="notif-slide">
      <div class="notif-panel" v-if="isOpen">
        <div class="notif-header">
          <span>Notifications</span>
          <button v-if="unreadCount > 0" @click="markAllRead" class="read-all-btn">
            Tout lire
          </button>
        </div>

        <div class="notif-list">
          <div v-if="loading" class="notif-empty">Chargement...</div>

          <div v-else-if="notifications.length === 0" class="notif-empty">
            🎉 Aucune notification
          </div>

          <div
            v-for="notif in notifications"
            :key="notif.id"
            class="notif-item"
            :class="{ unread: !notif.read_at }"
            @click="handleClick(notif)"
          >
            <div class="notif-icon" :style="{ background: (notif.color || '#6366f1') + '22', color: notif.color || '#6366f1' }">
              {{ notif.icon || '🔔' }}
            </div>
            <div class="notif-content">
              <p class="notif-title">{{ notif.title }}</p>
              <p class="notif-msg">{{ notif.message }}</p>
              <span class="notif-time">{{ timeAgo(notif.created_at) }}</span>
            </div>
            <div v-if="!notif.read_at" class="unread-dot"></div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const isOpen = ref(false)
const loading = ref(false)
const notifications = ref([])
const unreadCount = ref(0)
const wrapper = ref(null)

const togglePanel = () => { isOpen.value = !isOpen.value }

const handleClickOutside = (e) => {
  if (wrapper.value && !wrapper.value.contains(e.target)) {
    isOpen.value = false
  }
}

const fetchNotifications = async () => {
  loading.value = true
  try {
    const res = await axios.get('/notifications')
    notifications.value = res.data.notifications
    unreadCount.value = res.data.unread_count
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

const handleClick = async (notif) => {
  if (!notif.read_at) {
    await axios.post(`/notifications/${notif.id}/read`)
    notif.read_at = new Date().toISOString()
    unreadCount.value = Math.max(0, unreadCount.value - 1)
  }
  if (notif.data?.link) {
    router.push(notif.data.link)
    isOpen.value = false
  }
}

const markAllRead = async () => {
  await axios.post('/notifications/read-all')
  notifications.value.forEach(n => n.read_at = new Date().toISOString())
  unreadCount.value = 0
}

const timeAgo = (dateStr) => {
  const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000)
  if (diff < 60)    return 'À l\'instant'
  if (diff < 3600)  return `${Math.floor(diff / 60)} min`
  if (diff < 86400) return `${Math.floor(diff / 3600)}h`
  return `${Math.floor(diff / 86400)}j`
}

let interval
onMounted(() => {
  fetchNotifications()
  interval = setInterval(fetchNotifications, 60000)
  document.addEventListener('click', handleClickOutside)
})
onUnmounted(() => {
  clearInterval(interval)
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
.notif-wrapper { position: relative; }

.notif-btn {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
  position: relative;
  padding: 4px 6px;
  border-radius: 6px;
  transition: background 0.2s;
}
.notif-btn:hover { background: #f0efeb; }

.notif-badge {
  position: absolute;
  top: -4px; right: -4px;
  background: #ef4444;
  color: white;
  font-size: 10px;
  font-weight: 700;
  width: 18px; height: 18px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.notif-panel {
  position: absolute;
  top: calc(100% + 10px);
  right: 0;
  width: 340px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.15);
  z-index: 999;
  overflow: hidden;
  border: 1px solid #e5e7eb;
}

.notif-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 16px 12px;
  font-weight: 700;
  font-size: 15px;
  border-bottom: 1px solid #f0f0f0;
}

.read-all-btn {
  font-size: 12px;
  color: #6366f1;
  background: none;
  border: none;
  cursor: pointer;
  font-weight: 600;
}
.read-all-btn:hover { text-decoration: underline; }

.notif-list { max-height: 380px; overflow-y: auto; }

.notif-empty {
  padding: 40px;
  text-align: center;
  color: #9ca3af;
  font-size: 14px;
}

.notif-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px 16px;
  cursor: pointer;
  transition: background 0.2s;
  position: relative;
  border-bottom: 1px solid #f9fafb;
}
.notif-item:hover { background: #f9fafb; }
.notif-item.unread { background: #f5f3ff; }

.notif-icon {
  width: 38px; height: 38px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.notif-content { flex: 1; min-width: 0; }
.notif-title { font-size: 13px; font-weight: 600; color: #111; margin-bottom: 2px; }
.notif-msg   { font-size: 12px; color: #6b7280; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.notif-time  { font-size: 11px; color: #9ca3af; }

.unread-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: #6366f1;
  flex-shrink: 0;
  margin-top: 6px;
}

/* Dark mode */
.app.dark .notif-panel        { background: #16213e; border-color: #2e2e4e; }
.app.dark .notif-header       { border-color: #2e2e4e; color: #f0f0f0; }
.app.dark .notif-item         { border-color: #1e2a45; }
.app.dark .notif-item:hover   { background: #1e2a45; }
.app.dark .notif-item.unread  { background: #1a1a3e; }
.app.dark .notif-title        { color: #f0f0f0; }
.app.dark .notif-btn:hover    { background: #1e2a45; }

/* Transition */
.notif-slide-enter-active,
.notif-slide-leave-active { transition: opacity 0.2s, transform 0.2s; }
.notif-slide-enter-from,
.notif-slide-leave-to     { opacity: 0; transform: translateY(-8px); }
</style>