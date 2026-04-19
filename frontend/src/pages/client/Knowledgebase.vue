<!-- src/pages/client/KnowledgeBase.vue -->
<template>
  <div class="kb-page">

    <div class="page-header">
      <div>
        <h1>Base de connaissances</h1>
        <p>Trouvez des réponses à vos questions</p>
      </div>
    </div>

    <!-- Search hero -->
    <div class="search-hero">
      <div class="search-hero-box">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un article..." />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <div v-else>
      <!-- Catégories -->
      <div v-if="!searchQuery" class="categories-grid">
        <div
          v-for="category in categories"
          :key="category.knowledgebase_article_group_id"
          class="category-card"
          @click="selectedCategory = selectedCategory === category.knowledgebase_article_group_id ? null : category.knowledgebase_article_group_id"
          :class="{ active: selectedCategory === category.knowledgebase_article_group_id }"
        >
          <div class="cat-icon">📁</div>
          <div class="cat-name">{{ category.knowledgebase_article_group_name }}</div>
          <div class="cat-count">{{ getArticleCount(category.knowledgebase_article_group_id) }} articles</div>
        </div>
      </div>

      <!-- Articles -->
      <div class="articles-list">
        <div
          v-for="article in filteredArticles"
          :key="article.knowledgebase_article_id"
          class="article-card"
          @click="selectedArticle = selectedArticle?.knowledgebase_article_id === article.knowledgebase_article_id ? null : article"
        >
          <div class="article-header">
            <div class="article-title-row">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="article-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <h3>{{ article.knowledgebase_article_subject }}</h3>
            </div>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="{ transform: selectedArticle?.knowledgebase_article_id === article.knowledgebase_article_id ? 'rotate(180deg)' : '', transition: 'transform 0.2s' }"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div v-if="selectedArticle?.knowledgebase_article_id === article.knowledgebase_article_id" class="article-content" v-html="article.knowledgebase_article_description"></div>
        </div>

        <div v-if="filteredArticles.length === 0" class="no-data">
          Aucun article trouvé
        </div>
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()
const articles         = ref<any[]>([])
const categories       = ref<any[]>([])
const searchQuery      = ref('')
const selectedCategory = ref<number | null>(null)
const selectedArticle  = ref<any>(null)
const loading          = ref(false)
const toast            = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getArticleCount = (categoryId: number) =>
  articles.value.filter(a => a.knowledgebase_article_group_id === categoryId).length

const filteredArticles = computed(() => {
  let list = articles.value
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(a =>
      a.knowledgebase_article_subject?.toLowerCase().includes(q) ||
      a.knowledgebase_article_description?.toLowerCase().includes(q)
    )
  } else if (selectedCategory.value) {
    list = list.filter(a => a.knowledgebase_article_group_id === selectedCategory.value)
  }
  return list
})

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const [articlesRes, categoriesRes] = await Promise.all([
      axios.get('http://192.168.153.128:8000/api/client/knowledgebase/articles'),
      axios.get('http://192.168.153.128:8000/api/client/knowledgebase/categories')
    ])
    articles.value = articlesRes.data.data ?? articlesRes.data
categories.value = categoriesRes.data.data ?? categoriesRes.data
  } catch (error: any) {
    console.error('Erreur chargement:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
* { box-sizing: border-box; }
.kb-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.search-hero { margin-bottom: 1.5rem; }
.search-hero-box { position: relative; max-width: 560px; }
.search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-hero-box input { width: 100%; padding: 12px 16px 12px 44px; border: 0.5px solid #ddddd8; border-radius: 10px; font-size: 14px; background: #fff; color: #1a1a1a; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
.search-hero-box input:focus { outline: none; border-color: #7F77DD; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.categories-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.category-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; padding: 1rem; text-align: center; cursor: pointer; transition: transform 0.15s, box-shadow 0.15s, border-color 0.15s; }
.category-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }
.category-card.active { border-color: #CECBF6; background: #EEEDFE; }
.cat-icon { font-size: 24px; margin-bottom: 6px; }
.cat-name { font-size: 13px; font-weight: 500; color: #1a1a1a; }
.cat-count { font-size: 11px; color: #999; margin-top: 3px; }
.articles-list { display: flex; flex-direction: column; gap: 8px; }
.article-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; overflow: hidden; cursor: pointer; transition: box-shadow 0.15s; }
.article-card:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
.article-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem; }
.article-title-row { display: flex; align-items: center; gap: 8px; }
.article-icon { color: #534AB7; flex-shrink: 0; }
.article-header h3 { margin: 0; font-size: 14px; font-weight: 500; color: #1a1a1a; }
.article-content { padding: 0 1.25rem 1.25rem; font-size: 13px; color: #555; line-height: 1.7; border-top: 0.5px solid #f1f1ee; padding-top: 1rem; }
.no-data { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; }
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 600px) { .kb-page { padding: 1rem; } .categories-grid { grid-template-columns: repeat(2, 1fr); } }
</style>