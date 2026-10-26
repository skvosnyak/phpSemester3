<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

// Последняя статья, пришедшая по каналу вещания; null — окно скрыто
const article = ref(null);

onMounted(() => {
    // Канал и событие из App\Events\NewArticleEvent, данные — ключ 'article' из broadcastWith()
    window.Echo.channel('articles').listen('NewArticleEvent', (e) => {
        article.value = e.article;
    });
});

onUnmounted(() => {
    window.Echo.leaveChannel('articles');
});

function close() {
    article.value = null;
}
</script>

<template>
    <div v-if="article != null" class="push-overlay" @click.self="close">
        <div class="push-modal" role="alertdialog" aria-labelledby="push-title">
            <button type="button" class="push-close" aria-label="Закрыть" @click="close">&times;</button>
            <p id="push-title" class="push-label">Добавлена новая статья</p>
            <a class="push-link" :href="`/articles/${article.id}`">{{ article.title }}</a>
            <div class="push-actions">
                <a class="btn" :href="`/articles/${article.id}`">Читать</a>
                <button type="button" class="btn btn-secondary" @click="close">Закрыть</button>
            </div>
        </div>
    </div>
</template>
