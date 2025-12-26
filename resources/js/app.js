// Импортируем Bootstrap JS
import * as bootstrap from 'bootstrap';

// Делаем Bootstrap глобально доступным
window.bootstrap = bootstrap;

// Импортируем Bootstrap CSS
import 'bootstrap/dist/css/bootstrap.min.css';

// Импортируем Bootstrap Icons
import 'bootstrap-icons/font/bootstrap-icons.css';

// Импортируем ваши кастомные стили
import '../css/app.css';

// Когда документ загружен
document.addEventListener('DOMContentLoaded', function() {
    console.log('Bootstrap успешно загружен!');
    
    // Автоматическое закрытие алертов через 5 секунд
    const alerts = document.querySelectorAll('.alert:not(.permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    });
    
    // Подтверждение при удалении
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Вы уверены? Это действие нельзя отменить.')) {
                e.preventDefault();
            }
        });
    });
    
    // Расчет цены аренды
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    
    if (startInput && endInput) {
        const calculatePrice = () => {
            const pricePerHour = document.getElementById('price_per_hour')?.value || 0;
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            
            if (start && end && end > start) {
                const hours = Math.ceil((end - start) / (1000 * 60 * 60));
                const total = hours * pricePerHour;
                
                const priceDisplay = document.getElementById('total_price');
                if (priceDisplay) {
                    priceDisplay.textContent = total + ' ₽';
                    priceDisplay.classList.remove('d-none');
                }
            }
        };
        
        startInput.addEventListener('change', calculatePrice);
        endInput.addEventListener('change', calculatePrice);
    }
});