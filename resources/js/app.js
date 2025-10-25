import './bootstrap';

// Простой слушатель событий Pusher
if (window.Echo) {
    window.Echo.channel('articles')
        .listen('NewArticleEvent', (event) => {
            console.log('New article event received:', event);
            
            // Создаем уведомление
            const alert = document.createElement('div');
            alert.className = 'alert alert-primary alert-dismissible fade show';
            alert.innerHTML = `
                <strong>Новая статья!</strong> 
                <a href="/articles/${event.article.id}">${event.article.title}</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Добавляем в начало страницы
            const appContainer = document.getElementById('app');
            if (appContainer) {
                appContainer.appendChild(alert);
            }
        });
}
