// Бургер-меню
document.addEventListener('DOMContentLoaded', function() {
    const burger = document.querySelector('.burger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (burger) {
        burger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            burger.classList.toggle('active');
        });
    }
    
    initSlider();
    initScrollTop();
    autoHideToasts();
    initFormValidation();
    initQuantityButtons();
});

// Слайдер
function initSlider() {
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    const dotsContainer = document.querySelector('.slider-dots');
    
    if (!slides.length) return;
    
    let currentSlide = 0;
    let slideInterval;
    
    if (dotsContainer) {
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(index));
            dotsContainer.appendChild(dot);
        });
    }
    
    function goToSlide(index) {
        slides[currentSlide].classList.remove('active');
        const dots = document.querySelectorAll('.dot');
        if (dots.length) dots[currentSlide].classList.remove('active');
        
        currentSlide = (index + slides.length) % slides.length;
        
        slides[currentSlide].classList.add('active');
        if (dots.length) dots[currentSlide].classList.add('active');
    }
    
    function nextSlide() {
        goToSlide(currentSlide + 1);
    }
    
    function prevSlide() {
        goToSlide(currentSlide - 1);
    }
    
    function startAutoSlide() {
        slideInterval = setInterval(nextSlide, 3000);
    }
    
    function stopAutoSlide() {
        clearInterval(slideInterval);
    }
    
    if (nextBtn && prevBtn) {
        nextBtn.addEventListener('click', () => {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        });
        
        prevBtn.addEventListener('click', () => {
            prevSlide();
            stopAutoSlide();
            startAutoSlide();
        });
    }
    
    startAutoSlide();
    
    const sliderContainer = document.querySelector('.slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoSlide);
        sliderContainer.addEventListener('mouseleave', startAutoSlide);
    }
}

// Кнопка наверх
function initScrollTop() {
    const scrollBtn = document.querySelector('.scroll-top');
    if (!scrollBtn) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });
    
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Валидация форм
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    const existingError = field.parentElement.querySelector('.error-message');
    if (existingError) existingError.remove();
    field.classList.remove('error');
    
    switch(field.type) {
        case 'text':
            if (field.id === 'login') {
                if (!/^[a-zA-Z0-9]{6,}$/.test(value)) {
                    isValid = false;
                    errorMessage = 'Логин должен содержать минимум 6 символов (латиница и цифры)';
                }
            } else if (field.id === 'full_name') {
                if (!/^[а-яА-ЯёЁ\s]+$/.test(value)) {
                    isValid = false;
                    errorMessage = 'ФИО должно содержать только кириллицу и пробелы';
                }
            }
            break;
        case 'email':
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                isValid = false;
                errorMessage = 'Введите корректный email';
            }
            break;
        case 'tel':
            if (!/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(value)) {
                isValid = false;
                errorMessage = 'Формат: 8(XXX)XXX-XX-XX';
            }
            break;
        case 'password':
            if (value.length < 8) {
                isValid = false;
                errorMessage = 'Пароль должен содержать минимум 8 символов';
            }
            break;
    }
    
    if (!isValid && errorMessage) {
        field.classList.add('error');
        const error = document.createElement('div');
        error.className = 'error-message';
        error.textContent = errorMessage;
        field.parentElement.appendChild(error);
    }
    
    return isValid;
}

// Уведомления
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function autoHideToasts() {
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');
    const error = urlParams.get('error');
    
    if (message) showToast(decodeURIComponent(message), 'success');
    if (error) showToast(decodeURIComponent(error), 'error');
}

// Количество товара
function initQuantityButtons() {
    document.querySelectorAll('.quantity-input').forEach(input => {
        const btnMinus = input.parentElement.querySelector('.btn-minus');
        const btnPlus = input.parentElement.querySelector('.btn-plus');
        
        if (btnMinus) {
            btnMinus.addEventListener('click', () => {
                let val = parseInt(input.value);
                if (val > 1) {
                    input.value = val - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (btnPlus) {
            btnPlus.addEventListener('click', () => {
                let val = parseInt(input.value);
                input.value = val + 1;
                input.dispatchEvent(new Event('change'));
            });
        }
    });
}

// Фильтрация
function filterOrders() {
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('status', this.value);
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        });
    }
}

// Пагинация
function initPagination() {
    const pagination = document.querySelector('.pagination');
    if (!pagination) return;
    
    const buttons = pagination.querySelectorAll('.page-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            const page = this.dataset.page;
            const url = new URL(window.location.href);
            url.searchParams.set('page', page);
            window.location.href = url.toString();
        });
    });
}

// Подписка на новости
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    if (email) {
        showToast('Спасибо за подписку!', 'success');
        this.reset();
    }
});

filterOrders();
initPagination();
// Выпадающее меню пользователя
function initUserDropdown() {
    const userBtn = document.querySelector('.user-btn');
    const userDropdown = document.querySelector('.user-dropdown');
    
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });
        
        // Закрытие при клике вне меню
        document.addEventListener('click', function(e) {
            if (!userDropdown.contains(e.target)) {
                userDropdown.classList.remove('active');
            }
        });
        
        // Закрытие при нажатии ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && userDropdown.classList.contains('active')) {
                userDropdown.classList.remove('active');
            }
        });
    }
}

// Вызов при загрузке
document.addEventListener('DOMContentLoaded', function() {
    initUserDropdown();
    // ... остальные инициализации
});