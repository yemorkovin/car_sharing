@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Контакты</h1>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Контактная информация</h5>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="bi bi-telephone text-primary me-2"></i>
                                    <strong>Телефон:</strong> 8-800-123-45-67
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-envelope text-primary me-2"></i>
                                    <strong>Email:</strong> info@carsharing.ru
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-clock text-primary me-2"></i>
                                    <strong>Часы работы:</strong> круглосуточно
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-geo-alt text-primary me-2"></i>
                                    <strong>Адрес:</strong> г. Москва, ул. Примерная, д. 1
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Служба поддержки</h5>
                            <p>Наша служба поддержки работает 24/7. Мы готовы помочь вам:</p>
                            <ul>
                                <li>С бронированием автомобиля</li>
                                <li>С техническими проблемами</li>
                                <li>С вопросами по оплате</li>
                                <li>В случае ДТП или поломки</li>
                                <li>С любыми другими вопросами</li>
                            </ul>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Для экстренных случаев звоните по номеру: <strong>112</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Форма обратной связи</h5>
                    <form id="contactForm">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Ваше имя *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Телефон</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Тема *</label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="">Выберите тему</option>
                                <option value="booking">Бронирование</option>
                                <option value="technical">Технические вопросы</option>
                                <option value="payment">Оплата</option>
                                <option value="suggestion">Предложение</option>
                                <option value="complaint">Жалоба</option>
                                <option value="other">Другое</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Сообщение *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agree" required>
                            <label class="form-check-label" for="agree">
                                Я согласен с обработкой персональных данных
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Отправить сообщение</button>
                    </form>
                    
                    <div id="formMessage" class="mt-3" style="display: none;"></div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Часто задаваемые вопросы</h5>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Как зарегистрироваться в сервисе?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Для регистрации нажмите кнопку "Регистрация" в верхнем правом углу, заполните форму и подтвердите email.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Какие документы нужны для аренды?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Для аренды необходимы: паспорт, водительское удостоверение категории B (стаж от 2 лет).
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Как оплачивается аренда?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Оплата производится банковской картой. При бронировании сумма блокируется, окончательный расчет - после завершения аренды.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // В реальном проекте здесь должен быть AJAX запрос к серверу
        formMessage.textContent = 'Спасибо за ваше сообщение! Мы свяжемся с вами в ближайшее время.';
        formMessage.className = 'alert alert-success';
        formMessage.style.display = 'block';
        
        // Очистка формы
        contactForm.reset();
        
        // Скрыть сообщение через 5 секунд
        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000);
    });
});
</script>
@endsection