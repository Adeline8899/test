function confirmDelete(reviewId, isAdmin, isOwnReview) {
    let message = "";
    
    if (isOwnReview) {
        message = "Вы уверены, что хотите удалить СВОЙ отзыв? Это действие нельзя отменить.";
    } else if (isAdmin) {
        message = "Вы уверены, что хотите удалить этот отзыв? (Вы администратор)";
    } else {
        message = "Вы уверены, что хотите удалить этот отзыв?";
    }
    
    if (confirm(message)) {
        // Показываем индикатор загрузки
        document.body.style.cursor = 'wait';
        const originalTitle = document.title;
        document.title = "Удаление...";
        
        // Восстанавливаем после небольшой задержки
        setTimeout(function() {
            document.body.style.cursor = 'default';
            document.title = originalTitle;
        }, 1000);
        
        window.location.href = 'delete_reviews.php?id=' + reviewId;
        return true;
    }
    return false;
}