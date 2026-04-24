<template>
  <!-- FAB Button -->
  <div class="nexa-fab" :class="{ open: isOpen }" @click="toggleChat">
    <div class="fab-inner">
      <svg v-if="!isOpen" viewBox="0 0 24 24" fill="none" class="fab-icon">
        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" fill="currentColor" opacity=".15"/>
        <path d="M8 10h8M8 14h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="18" cy="6" r="4" fill="#22d3ee"/>
        <path d="M16.5 6h3M18 4.5v3" stroke="white" stroke-width="1.2" stroke-linecap="round"/>
      </svg>
      <svg v-else viewBox="0 0 24 24" fill="none" class="fab-icon">
        <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </div>
    <div v-if="!isOpen" class="fab-pulse"></div>
    <div v-if="unreadCount > 0 && !isOpen" class="fab-badge">{{ unreadCount }}</div>
  </div>

  <!-- Chat Panel -->
  <Transition name="chat-enter">
    <div v-if="isOpen" class="nexa-chat">

      <!-- Header -->
      <div class="chat-header">
        <div class="header-glow"></div>
        <div class="header-content">
          <div class="bot-avatar">
            <div class="avatar-ring"></div>
            <span class="avatar-emoji">🤖</span>
            <div class="status-dot"></div>
          </div>
          <div class="bot-info">
            <h3 class="bot-name">NexaBot</h3>
            <p class="bot-status">
              <span class="status-indicator"></span>
              متصل الآن · يفهم العربية والفرنسية
            </p>
          </div>
        </div>
        <div class="header-actions">
          <button class="hdr-btn" @click="clearChat" title="مسح">
            <svg viewBox="0 0 24 24" fill="none"><path d="M3 6h18M19 6l-1 14H6L5 6M8 6V4h8v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <button class="hdr-btn" @click="toggleChat" title="إغلاق">
            <svg viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
          </button>
        </div>
      </div>

      <!-- Context pills -->
      <div class="context-bar">
        <span class="ctx-pill" v-for="ctx in contextPills" :key="ctx.label" @click="sendSuggestion(ctx.query)">
          <span class="ctx-icon">{{ ctx.icon }}</span>{{ ctx.label }}
        </span>
      </div>

      <!-- Messages -->
      <div class="messages-area" ref="messagesEl">
        <!-- Welcome -->
        <div v-if="messages.length === 0" class="welcome-block">
          <div class="welcome-icon">✨</div>
          <h4 class="welcome-title">مرحباً! أنا NexaBot</h4>
          <p class="welcome-sub">اسألني أي شيء عن NexaCRM — بالعربي، الفرنسي، أو الإنجليزي</p>
          <div class="suggestion-grid">
            <button v-for="s in suggestions" :key="s.text" class="sug-card" @click="sendSuggestion(s.text)">
              <span class="sug-icon">{{ s.icon }}</span>
              <span class="sug-text">{{ s.text }}</span>
            </button>
          </div>
        </div>

        <!-- Message list -->
        <TransitionGroup name="msg" tag="div" class="msg-list">
          <div v-for="(msg, i) in messages" :key="i" class="msg-row" :class="msg.role">
            <div v-if="msg.role === 'assistant'" class="msg-avatar-sm">🤖</div>
            <div class="msg-bubble" :class="msg.role">
              <div class="bubble-content" v-html="formatMessage(msg.content)"></div>
              <div class="bubble-meta">
                <span class="msg-time">{{ msg.time }}</span>
                <span v-if="msg.role === 'user'" class="msg-status">✓✓</span>
              </div>
            </div>
          </div>
        </TransitionGroup>

        <!-- Typing -->
        <div v-if="loading" class="msg-row assistant typing-row">
          <div class="msg-avatar-sm">🤖</div>
          <div class="msg-bubble assistant typing-bubble">
            <div class="typing-dots">
              <span></span><span></span><span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Input -->
      <div class="input-area">
        <div class="input-wrapper" :class="{ focused: inputFocused }">
          <textarea
            v-model="inputText"
            @keydown.enter.exact.prevent="sendMessage"
            @focus="inputFocused = true"
            @blur="inputFocused = false"
            @input="autoResize"
            ref="inputEl"
            :disabled="loading"
            placeholder="اكتب سؤالك... / Posez votre question..."
            class="chat-textarea"
            rows="1"
          ></textarea>
          <div class="input-actions">
            <span class="input-hint">Enter ↵</span>
            <button
              @click="sendMessage"
              :disabled="loading || !inputText.trim()"
              class="send-btn"
              :class="{ active: inputText.trim() }"
            >
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </div>
        <p class="input-footer">NexaBot · بيانات NexaCRM الحقيقية</p>
      </div>

    </div>
  </Transition>
</template>

<script setup>
import { ref, nextTick } from 'vue'

import axios from 'axios'
const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
})
apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})
const isOpen = ref(false)
const loading = ref(false)
const inputText = ref('')
const inputFocused = ref(false)
const messages = ref([])
const messagesEl = ref(null)
const inputEl = ref(null)
const unreadCount = ref(0)

const contextPills = [
  { icon: '👥', label: 'Clients', query: 'كم عدد العملاء النشطين؟' },
  { icon: '🎯', label: 'Leads', query: 'كم عدد الـ leads الجديدة هذا الشهر؟' },
  { icon: '💰', label: 'Factures', query: 'ما هي الفواتير المتأخرة؟' },
  { icon: '📋', label: 'Tâches', query: 'ما هي المهام العالقة؟' },
  { icon: '🎟️', label: 'Tickets', query: 'كم تذكرة دعم مفتوحة؟' },
]

const suggestions = [
  { icon: '📊', text: 'ملخص نشاط NexaCRM اليوم' },
  { icon: '💸', text: 'Quelles factures sont en retard ?' },
  { icon: '🎯', text: 'أي leads بدون تواصل منذ أسبوع؟' },
  { icon: '📈', text: 'Quel est le revenu ce mois ?' },
  { icon: '🔥', text: 'أهم 5 عملاء حسب المشاريع' },
  { icon: '⚠️', text: 'Tickets urgents non résolus ?' },
]

// DB Schema summary to inject as context
const DB_CONTEXT = `
Tu es NexaBot, l'assistant IA de NexaCRM. Tu réponds en arabe, français ou anglais selon la langue de l'utilisateur.

Base de données NexaCRM — tables principales:
- clients (client_id, client_company_name, client_status, client_created, client_phone, client_description)
- leads (lead_id, lead_firstname, lead_lastname, lead_email, lead_phone, lead_company_name, lead_value, lead_status, lead_source, lead_converted, lead_created)
- leads_status (leadstatus_id, leadstatus_title, leadstatus_color)
- invoices (invoice_id, invoice_number, invoice_clientid, invoice_status[unpaid/paid/overdue/draft/cancelled], invoice_total, invoice_date, invoice_duedate)
- tasks (task_id, task_name, task_status, task_priority, task_clientid, task_startdate, task_duedate, task_assignees)
- tickets (ticket_id, ticket_subject, ticket_status, ticket_priority[low/medium/high/urgent], ticket_clientid, ticket_created)
- projects (project_id, project_name, project_status, project_clientid, project_start_date, project_deadline, project_budget)
- expenses (expense_id, expense_name, expense_amount, expense_date, expense_category)
- payments (payment_id, payment_invoiceid, payment_amount, payment_date, payment_mode)
- users (id, first_name, last_name, email, type[admin/staff/client], status[active/inactive])
- contracts (contract_id, contract_subject, contract_clientid, contract_start_date, contract_end_date, contract_value)
- estimates (estimate_id, estimate_clientid, estimate_status, estimate_total, estimate_date)
- proposals (proposal_id, proposal_subject, proposal_clientid, proposal_status, proposal_total)

Tu peux:
- Donner des statistiques et analyses sur les données
- Expliquer les fonctionnalités de NexaCRM
- Aider à comprendre les relations entre les modules
- Répondre en arabe dialectal tunisien si l'utilisateur écrit en arabe
- Donner des conseils sur l'utilisation du CRM

Sois concis, utile et professionnel. Utilise des emojis avec modération.
`

function toggleChat() {
  isOpen.value = !isOpen.value
  if (isOpen.value) {
    unreadCount.value = 0
    nextTick(() => inputEl.value?.focus())
  }
}

function clearChat() {
  messages.value = []
}

function sendSuggestion(text) {
  inputText.value = text
  sendMessage()
}

async function sendMessage() {
  const text = inputText.value.trim()
  if (!text || loading.value) return

  messages.value.push({
    role: 'user',
    content: text,
    time: now()
  })

  inputText.value = ''
  loading.value = true
  await scrollToBottom()

  // Reset textarea height
  if (inputEl.value) inputEl.value.style.height = 'auto'

  try {
    const { data } = await apiClient.post('/admin/ai/chat', {
      message: text,
      context: DB_CONTEXT,
      history: messages.value.slice(-6).map(m => ({
        role: m.role,
        content: m.content
      }))
    })

    messages.value.push({
      role: 'assistant',
      content: data.reply || data.message || 'حدث خطأ في الرد',
      time: now()
    })
  } catch (err) {
    messages.value.push({
      role: 'assistant',
      content: '❌ Service temporairement indisponible. Réessayez dans un instant.',
      time: now()
    })
  } finally {
    loading.value = false
    await scrollToBottom()
    if (!isOpen.value) unreadCount.value++
  }
}

function formatMessage(text) {
  if (!text) return ''
  return text
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/\*(.*?)\*/g, '<em>$1</em>')
    .replace(/`(.*?)`/g, '<code>$1</code>')
    .replace(/^### (.+)$/gm, '<h4>$1</h4>')
    .replace(/^## (.+)$/gm, '<h3>$1</h3>')
    .replace(/^- (.+)$/gm, '<li>$1</li>')
    .replace(/(<li>[\s\S]*?<\/li>)/g, '<ul>$1</ul>')
    .replace(/\n\n/g, '</p><p>')
    .replace(/\n/g, '<br>')
}

function autoResize(e) {
  e.target.style.height = 'auto'
  e.target.style.height = Math.min(e.target.scrollHeight, 120) + 'px'
}

async function scrollToBottom() {
  await nextTick()
  if (messagesEl.value) {
    messagesEl.value.scrollTo({ top: messagesEl.value.scrollHeight, behavior: 'smooth' })
  }
}

function now() {
  return new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
}
</script>

<style scoped>
/* ─── Variables ─── */
:root {
  --nexa-primary: #6366f1;
  --nexa-secondary: #0ea5e9;
  --nexa-accent: #22d3ee;
  --nexa-dark: #0f172a;
  --nexa-surface: #1e293b;
  --nexa-border: rgba(148, 163, 184, 0.12);
  --nexa-text: #e2e8f0;
  --nexa-muted: #64748b;
}

/* ─── FAB ─── */
.nexa-fab {
  position: fixed;
  bottom: 28px;
  right: 28px;
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: linear-gradient(135deg, #6366f1, #0ea5e9);
  cursor: pointer;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 32px rgba(99, 102, 241, 0.45);
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
  user-select: none;
}
.nexa-fab:hover { transform: scale(1.1); box-shadow: 0 12px 40px rgba(99, 102, 241, 0.6); }
.nexa-fab.open { background: linear-gradient(135deg, #475569, #334155); box-shadow: 0 4px 16px rgba(0,0,0,0.3); }

.fab-inner { color: white; display: flex; align-items: center; justify-content: center; }
.fab-icon { width: 24px; height: 24px; }

.fab-pulse {
  position: absolute;
  width: 100%; height: 100%;
  border-radius: 50%;
  background: linear-gradient(135deg, #6366f1, #0ea5e9);
  animation: pulse-ring 2.5s ease-out infinite;
  opacity: 0;
}
@keyframes pulse-ring {
  0% { transform: scale(1); opacity: 0.6; }
  100% { transform: scale(1.7); opacity: 0; }
}

.fab-badge {
  position: absolute;
  top: -4px; right: -4px;
  background: #ef4444;
  color: white;
  font-size: 10px;
  font-weight: 700;
  min-width: 18px; height: 18px;
  border-radius: 9px;
  display: flex; align-items: center; justify-content: center;
  border: 2px solid white;
}

/* ─── Chat Panel ─── */
.nexa-chat {
  position: fixed;
  bottom: 100px;
  right: 28px;
  width: 400px;
  height: 600px;
  background: #0f172a;
  border-radius: 20px;
  box-shadow: 0 25px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(99,102,241,0.2);
  z-index: 9998;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  font-family: 'Segoe UI', system-ui, sans-serif;
}

/* ─── Header ─── */
.chat-header {
  position: relative;
  background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
  padding: 16px 16px 12px;
  border-bottom: 1px solid rgba(99,102,241,0.2);
  overflow: hidden;
}
.header-glow {
  position: absolute;
  top: -30px; left: -30px;
  width: 120px; height: 120px;
  background: radial-gradient(circle, rgba(99,102,241,0.3) 0%, transparent 70%);
  pointer-events: none;
}
.header-content {
  display: flex;
  align-items: center;
  gap: 12px;
  position: relative;
}
.header-actions {
  display: flex;
  gap: 6px;
  margin-left: auto;
}

.bot-avatar {
  position: relative;
  width: 44px; height: 44px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.avatar-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: linear-gradient(135deg, #6366f1, #22d3ee);
  padding: 2px;
}
.avatar-ring::after {
  content: '';
  position: absolute;
  inset: 2px;
  border-radius: 50%;
  background: #1e1b4b;
}
.avatar-emoji {
  position: relative;
  z-index: 1;
  font-size: 22px;
}
.status-dot {
  position: absolute;
  bottom: 1px; right: 1px;
  width: 10px; height: 10px;
  background: #22c55e;
  border-radius: 50%;
  border: 2px solid #0f172a;
  z-index: 2;
  animation: status-pulse 2s ease-in-out infinite;
}
@keyframes status-pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.6; }
}

.bot-name {
  margin: 0;
  font-size: 15px;
  font-weight: 700;
  color: #f1f5f9;
  letter-spacing: 0.3px;
}
.bot-status {
  margin: 2px 0 0;
  font-size: 11px;
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 5px;
}
.status-indicator {
  display: inline-block;
  width: 6px; height: 6px;
  background: #22c55e;
  border-radius: 50%;
}

.hdr-btn {
  width: 30px; height: 30px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 8px;
  color: #64748b;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.2s;
}
.hdr-btn:hover { background: rgba(255,255,255,0.12); color: #e2e8f0; }
.hdr-btn svg { width: 14px; height: 14px; }

/* ─── Context Bar ─── */
.context-bar {
  display: flex;
  gap: 6px;
  padding: 10px 14px;
  overflow-x: auto;
  background: #0f172a;
  border-bottom: 1px solid rgba(148,163,184,0.06);
  scrollbar-width: none;
}
.context-bar::-webkit-scrollbar { display: none; }
.ctx-pill {
  flex-shrink: 0;
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 5px 10px;
  background: rgba(99,102,241,0.1);
  border: 1px solid rgba(99,102,241,0.2);
  border-radius: 20px;
  font-size: 11px;
  color: #a5b4fc;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}
.ctx-pill:hover { background: rgba(99,102,241,0.2); color: #c7d2fe; }
.ctx-icon { font-size: 12px; }

/* ─── Messages ─── */
.messages-area {
  flex: 1;
  overflow-y: auto;
  padding: 16px 14px;
  display: flex;
  flex-direction: column;
  gap: 4px;
  scrollbar-width: thin;
  scrollbar-color: #1e293b transparent;
}
.messages-area::-webkit-scrollbar { width: 4px; }
.messages-area::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }

/* Welcome */
.welcome-block {
  text-align: center;
  padding: 8px 0 16px;
}
.welcome-icon { font-size: 36px; margin-bottom: 12px; }
.welcome-title { margin: 0 0 6px; font-size: 16px; color: #f1f5f9; font-weight: 600; }
.welcome-sub { margin: 0 0 16px; font-size: 12px; color: #64748b; line-height: 1.5; }

.suggestion-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
}
.sug-card {
  background: rgba(30,41,59,0.8);
  border: 1px solid rgba(148,163,184,0.1);
  border-radius: 12px;
  padding: 10px 12px;
  cursor: pointer;
  text-align: right;
  transition: all 0.2s;
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.sug-card:hover {
  background: rgba(99,102,241,0.15);
  border-color: rgba(99,102,241,0.3);
  transform: translateY(-1px);
}
.sug-icon { font-size: 18px; }
.sug-text { font-size: 11px; color: #94a3b8; line-height: 1.4; }

/* Messages */
.msg-list { display: flex; flex-direction: column; gap: 8px; }
.msg-row {
  display: flex;
  align-items: flex-end;
  gap: 8px;
}
.msg-row.user { flex-direction: row-reverse; }

.msg-avatar-sm {
  width: 28px; height: 28px;
  background: rgba(99,102,241,0.15);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px;
  flex-shrink: 0;
}

.msg-bubble {
  max-width: 78%;
  padding: 10px 14px;
  border-radius: 16px;
  font-size: 13px;
  line-height: 1.6;
  position: relative;
}
.msg-bubble.user {
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  color: white;
  border-bottom-right-radius: 4px;
  text-align: right;
}
.msg-bubble.assistant {
  background: #1e293b;
  color: #e2e8f0;
  border-bottom-left-radius: 4px;
  border: 1px solid rgba(148,163,184,0.08);
}

.bubble-content :deep(strong) { color: #a5b4fc; font-weight: 600; }
.bubble-content :deep(code) {
  background: rgba(99,102,241,0.15);
  padding: 1px 5px;
  border-radius: 4px;
  font-size: 12px;
  font-family: 'Fira Code', monospace;
}
.bubble-content :deep(ul) { margin: 6px 0 0; padding-right: 16px; }
.bubble-content :deep(li) { margin-bottom: 3px; }
.bubble-content :deep(h3), .bubble-content :deep(h4) { margin: 8px 0 4px; color: #a5b4fc; }

.bubble-meta {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-top: 5px;
}
.msg-time { font-size: 10px; opacity: 0.45; }
.msg-status { font-size: 10px; color: #22d3ee; }

/* Typing */
.typing-bubble { padding: 14px 16px !important; }
.typing-dots { display: flex; gap: 4px; align-items: center; }
.typing-dots span {
  width: 6px; height: 6px;
  background: #475569;
  border-radius: 50%;
  animation: dot-bounce 1.4s ease-in-out infinite;
}
.typing-dots span:nth-child(2) { animation-delay: 0.2s; }
.typing-dots span:nth-child(3) { animation-delay: 0.4s; }
@keyframes dot-bounce {
  0%, 80%, 100% { transform: translateY(0); background: #475569; }
  40% { transform: translateY(-6px); background: #6366f1; }
}

/* ─── Input ─── */
.input-area {
  padding: 12px 14px 10px;
  border-top: 1px solid rgba(148,163,184,0.08);
  background: #0f172a;
}
.input-wrapper {
  display: flex;
  align-items: flex-end;
  gap: 8px;
  background: #1e293b;
  border-radius: 14px;
  padding: 8px 8px 8px 14px;
  border: 1px solid rgba(148,163,184,0.1);
  transition: border-color 0.2s, box-shadow 0.2s;
}
.input-wrapper.focused {
  border-color: rgba(99,102,241,0.4);
  box-shadow: 0 0 0 3px rgba(99,102,241,0.08);
}

.chat-textarea {
  flex: 1;
  background: transparent;
  border: none;
  outline: none;
  color: #e2e8f0;
  font-size: 13px;
  line-height: 1.5;
  resize: none;
  font-family: inherit;
  direction: rtl;
  max-height: 120px;
  min-height: 20px;
}
.chat-textarea::placeholder { color: #475569; }

.input-actions {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
}
.input-hint { font-size: 10px; color: #334155; white-space: nowrap; }
.send-btn {
  width: 34px; height: 34px;
  border-radius: 10px;
  border: none;
  background: #1e293b;
  color: #475569;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.2s;
}
.send-btn svg { width: 16px; height: 16px; }
.send-btn.active {
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  color: white;
  box-shadow: 0 4px 12px rgba(99,102,241,0.4);
}
.send-btn:disabled:not(.active) { opacity: 0.4; cursor: not-allowed; }

.input-footer {
  margin: 6px 0 0;
  font-size: 10px;
  color: #1e293b;
  text-align: center;
  letter-spacing: 0.5px;
}
.input-wrapper.focused ~ .input-footer { color: #334155; }

/* ─── Transitions ─── */
.chat-enter-enter-active {
  transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.chat-enter-leave-active {
  transition: all 0.2s ease-in;
}
.chat-enter-enter-from,
.chat-enter-leave-to {
  opacity: 0;
  transform: translateY(20px) scale(0.95);
}

.msg-enter-active { transition: all 0.25s ease; }
.msg-enter-from { opacity: 0; transform: translateY(8px); }
</style>