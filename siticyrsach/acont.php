<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: avtoriz.php');
    exit;
}
$stmt = $pdo->prepare("SELECT name, email, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch() ?: ['name' => 'Пользователь', 'email' => '—', 'created_at' => '—'];
?> 

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аккаунт | Сити Центр</title>
    <link rel="stylesheet" href="acont.css">
</head>
<body>
    <header>
        <div classs="logo-container">
            <a href="index.html"><img src="logo.webp" alt="logo" class="logo"></a>
            <a href="index.html"><span class="logo-text">Гид Сити Центр</span></a>
            <button class="button1"> <a href="avtoriz.php">Выйти</a></button>
            <button class="button"> <a href="avtoriz.php">Авторизация</a></button>
            <button class="button"> <a href="reg.php">Регистрация</a></button>
            <button class="form"> <a href="novosti.html">Новости</a></button>
            <button class="form"> <a href="events.html">Мероприятия</a></button>
            
        </div>
    </header>
<body>
<main class="container">
<div class="account-tabs">
    <a href="#events" class="tab active" id="events-tab">
        <i class="fas fa-calendar-alt"></i> Мероприятия
    </a>
    <a href="#history" class="tab" id="history-tab">
        <i class="fas fa-history"></i> История
    </a>
    <a href="#profile" class="tab" id="profile-tab">
        <i class="fas fa-user"></i> Профиль
    </a>
</div>
<div id="events" class="tab-content active">
    <h1 class="page-title">Предстоящие мероприятия</h1>
    <p class="page-subtitle">Запишитесь на интересующие вас события в Сити Центре</p>
    
    <div class="events-grid">
        <div class="event-card" data-category="music">
            <img src="gaz.webp" 
                    alt="Джазовый вечер на набережной" 
                    class="card-image">
            <div class="card-content">
                <span class="card-category">Музыка</span>
                <h3 class="card-title">Джазовый вечер на набережной</h3>
                <p class="card-description">
                    Уникальная возможность насладиться живыми выступлениями джазовых коллективов под открытым небом. 
                    Вечер наполнен атмосферой ретро и современными аранжировками.
                </p>
                <div class="card-meta">
                    <span><i class="far fa-calendar"></i> 20 августа 2026</span>
                    <span><i class="far fa-clock"></i> 17:00 - 20:00</span>
                </div>
                <div class="card-actions">
                    <div class="card-price free">Вход свободный</div>
                    <a href="#" class="card-btn">Записаться</a>
                </div>
            </div>
        </div>
       
        <div class="event-card" data-category="art">
            <img src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                    alt="Выставка современного искусства" 
                    class="card-image">
            <div class="card-content">
                <span class="card-category">Искусство</span>
                <h3 class="card-title">Выставка современного искусства "Городские слои"</h3>
                <p class="card-description">
                    Экспозиция работ молодых художников, исследующих тему городской среды, архитектуры и человеческих отношений. 
                    Интерактивные инсталляции и мультимедийные проекты.
                </p>
                <div class="card-meta">
                    <span><i class="far fa-calendar"></i> 15-30 сентября 2026</span>
                    <span><i class="far fa-clock"></i> 10:00 - 20:00</span>
                </div>
                <div class="card-actions">
                    <div class="card-price free">450 ₽</div>
                    <a href="#" class="card-btn">Записаться</a>
                </div>
            </div>
        </div>
        
        <div class="event-card" data-category="family">
            <img src="baby.webp" 
                    alt="Детский научный фестиваль" 
                    class="card-image">
            <div class="card-content">
                <span class="card-category">Семейные</span>
                <h3 class="card-title">Детский научный фестиваль "Экспериментариум"</h3>
                <p class="card-description">
                    Интерактивная выставка научных экспериментов, мастер-классы по робототехнике, химические шоу и увлекательные лекции. 
                    Идеально для детей от 5 до 15 лет и их родителей.
                </p>
                <div class="card-meta">
                    <span><i class="far fa-calendar"></i> 29 июля 2026</span>
                    <span><i class="far fa-clock"></i> 11:00 - 18:00</span>
                </div>
                <div class="card-actions">
                    <div class="card-price free">600 ₽</div>
                    <a href="#" class="card-btn2">Уже записан</a>
                </div>
            </div>
        </div>
        
        <div class="event-card" data-category="music">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                    alt="Классическая музыка на заднем выходи Сити Центра" 
                    class="card-image">
            <div class="card-content">
                <span class="card-category">Музыка</span>
                <h3 class="card-title">Классическая музыка на заднем выходе Сити Центра</h3>
                <p class="card-description">
                    Произведения Баха, Моцарта и Чайковского в исполнении камерного оркестра в акустике старинного собора. 
                    Уникальная атмосфера и неповторимое звучание классических шедевров.
                </p>
                <div class="card-meta">
                    <span><i class="far fa-calendar"></i> 1 октября 2025</span>
                    <span><i class="far fa-clock"></i> 19:30 - 21:30</span>
                </div>
                <div class="card-actions">
                    <div class="card-price">от 1 500 ₽</div>
                    <a href="#" class="card-btn1">Закончилось</a>
                </div>
            </div>
        </div>
        
        <div class="event-card" data-category="art">
        <img src="https://images.unsplash.com/photo-1545235617-9465d2a55698?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                alt="Мастер-класс по живописи" 
                class="card-image">
        <div class="card-content">
            <span class="card-category">Искусство</span>
            <h3 class="card-title">Мастер-класс по живописи "Городской пейзаж"</h3>
            <p class="card-description">
                Научитесь передавать атмосферу города на холсте под руководством профессионального художника. 
                Все материалы предоставляются, подходит для любого уровня подготовки.
            </p>
            <div class="card-meta">
                <span><i class="far fa-calendar"></i> 5 октября 2025</span>
                <span><i class="far fa-clock"></i> 14:00 - 17:00</span>
            </div>
            <div class="card-actions">
                <div class="card-price">2 500 ₽</div>
                <a href="#" class="card-btn1">Закончилось</a>
            </div>
        </div>
    </div>
    </div>
</div>

        <div id="history" class="tab-content">
            <h1 class="page-title">История мероприятий</h1>
            <p class="page-subtitle">Ваше участие в событиях Сити Центра</p>
            
            <div class="history-list">
                <div class="history-item">
                    <div class="history-info">
                        <h4>Мастер-класс по веб-разработке</h4>
                        <div class="history-details">
                            <span><i class="far fa-calendar"></i> 12 ноября 2024, 16:00</span>
                            <span><i class="fas fa-map-marker-alt"></i> Коворкинг "Техноград"</span>
                        </div>
                    </div>
                    <div class="history-status status-upcoming">Запланировано</div>
                </div>
                
                <div class="history-item">
                    <div class="history-info">
                        <h4>Экскурсия по историческому центру</h4>
                        <div class="history-details">
                            <span><i class="far fa-calendar"></i> 15 сентября 2024, 14:00</span>
                            <span><i class="fas fa-map-marker-alt"></i> Площадь Революции</span>
                        </div>
                    </div>
                    <div class="history-status status-completed">Посещено</div>
                </div>
                
                <div class="history-item">
                    <div class="history-info">
                        <h4>Концерт симфонического оркестра</h4>
                        <div class="history-details">
                            <span><i class="far fa-calendar"></i> 2 сентября 2024, 19:00</span>
                            <span><i class="fas fa-map-marker-alt"></i> Городская филармония</span>
                        </div>
                    </div>
                    <div class="history-status status-completed">Посещено</div>
                </div>
                
                <div class="history-item">
                    <div class="history-info">
                        <h4>Выставка современной фотографии</h4>
                        <div class="history-details">
                            <span><i class="far fa-calendar"></i> 25 августа 2024, 11:00</span>
                            <span><i class="fas fa-map-marker-alt"></i> Музей современного искусства</span>
                        </div>
                    </div>
                    <div class="history-status status-cancelled">Отменено</div>
                </div>
                
                <div class="history-item">
                    <div class="history-info">
                        <h4>Лекция "Будущее городского транспорта"</h4>
                        <div class="history-details">
                            <span><i class="far fa-calendar"></i> 10 августа 2024, 18:30</span>
                            <span><i class="fas fa-map-marker-alt"></i> Политехнический университет</span>
                        </div>
                    </div>
                    <div class="history-status status-completed">Посещено</div>
                </div>
            </div>
        </div>
        
        <div id="profile" class="tab-content">
            <h1 class="page-title">Личный профиль</h1>
            <p class="page-subtitle">Ваши данные и настройки аккаунта</p>
            
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">АС</div>
                    <div class="profile-info">
                        <h3>Анна Смирнова</h3>
                        <p>Участница с 15 марта 2024 года</p>
                    </div>
                </div>
                
                <div class="profile-details">
                    <div class="detail-item">
                        <div class="detail-label">Email</div>
                        <div class="detail-value">anna.smirnova@example.com</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Телефон</div>
                        <div class="detail-value">+7 (912) 345-67-89</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Город</div>
                        <div class="detail-value">Находка</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Дата рождения</div>
                        <div class="detail-value">15 мая 1990</div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-label">Статистика</div>
                        <div class="detail-value">Посетил(а) 8 мероприятий</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="register-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Запись на мероприятие</h3>
                <button class="close-modal">&times;</button>
            </div>
            <p id="modal-event-name" style="margin-bottom: 20px; font-weight: 600; color: #2c3e50;"></p>
            
            <div class="detail-item">
                <div class="detail-label">Ваше имя</div>
                <div class="detail-value">Анна Смирнова</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Email для подтверждения</div>
                <div class="detail-value">anna.smirnova@example.com</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Количество билетов</div>
                <select id="ticket-count" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
                    <option value="1">1 билет</option>
                    <option value="2">2 билета</option>
                    <option value="3">3 билета</option>
                    <option value="4">4 билета</option>
                </select>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Комментарий (необязательно)</div>
                <textarea id="event-comment" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;" placeholder="Ваши пожелания или вопросы"></textarea>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button id="confirm-register" class="btn btn-primary" style="flex: 1;">Подтвердить запись</button>
                <button id="cancel-register" class="btn btn-secondary" style="flex: 1;">Отмена</button>
            </div>
        </div>
    </div>

    <footer class="absolute-footer">
    <div class="absolute-wrapper">
        <div class="footer-row">
            <div class="footer-item">
                <strong>КОНТАКТЫ</strong><br>
                +7 (4236) 62-39-99 офис<br>
                +7 (4236) 62-42-22 офис<br>
                +7 (4236) 70-19-19 администратор<br>
                г. Находка ул. Проспект Мира, д.65<br>
                info.citycenter@mail.ru
            </div>
            
            <div class="footer-item">
                <strong>СОЦИАЛЬНЫЕ СЕТИ</strong><br>
                <a href="https://vk.com/citycentr_nhk" target="_blank" class="social-icon" aria-label="ВКонтакте">VK</a>
                <a href="https://t.me/citycentr_nhk" target="_blank" class="social-icon" aria-label="Telegram">TG</a>
                <a href="https://rutube.ru/channel/44262034/" target="_blank" class="social-icon" aria-label="Rutube">R</a>
            </div>
            
            <div class="footer-item">
                <strong>ЮРИДИЧЕСКАЯ ИНФОРМАЦИЯ</strong><br>
                ИП БАБЕНКО ОЛЕГ НИКОЛАЕВИЧ<br>
                ИНН: 123456789012<br>
                ОГРНИП: 123456789012345
            </div>
        </div>
        
        <div class="footer-row bottom-row">
            <div class="copyright">
                © 2026 Гид Сити Центр. Все права защищены.
            </div>
        </div>
    </div>
    </footer>

    <script>
        const userData = {
            name: "Анна Смирнова",
            email: "anna.smirnova@example.com",
            phone: "+7 (912) 345-67-89",
            city: "Москва",
            joinDate: "15 марта 2023"
        };
        
        const userEvents = [
            { name: "Мастер-класс по веб-разработке", date: "12 ноября 2024", status: "upcoming" },
            { name: "Экскурсия по историческому центру", date: "15 сентября 2024", status: "completed" },
            { name: "Концерт симфонического оркестра", date: "2 сентября 2024", status: "completed" },
            { name: "Выставка современной фотографии", date: "25 августа 2024", status: "cancelled" },
            { name: "Лекция 'Будущее городского транспорта'", date: "10 августа 2024", status: "completed" }
        ];
        
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.user-name').textContent = userData.name;
            
            document.querySelectorAll('.tab').forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    document.querySelectorAll('.tab').forEach(t => {
                        t.classList.remove('active');
                    });
                    
                    document.querySelectorAll('.tab-content').forEach(c => {
                        c.classList.remove('active');
                    });
                    
                    this.classList.add('active');
                    

                    const targetId = this.getAttribute('href').substring(1);
                    document.getElementById(targetId).classList.add('active');
                });
            });
            
            document.querySelector('.logout-btn').addEventListener('click', function() {
                if (confirm('Вы уверены, что хотите выйти из аккаунта?')) {
                    alert('Вы вышли из аккаунта. Перенаправление на главную страницу...');
                }
            });

            document.querySelectorAll('.register-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const eventName = this.getAttribute('data-event');
                    
                    document.getElementById('modal-event-name').textContent = eventName;
                    
                    document.getElementById('register-modal').style.display = 'flex';
                });
            });
            
            document.querySelector('.close-modal').addEventListener('click', function() {
                document.getElementById('register-modal').style.display = 'none';
            });
            
            document.getElementById('cancel-register').addEventListener('click', function() {
                document.getElementById('register-modal').style.display = 'none';
            });
            
            document.getElementById('confirm-register').addEventListener('click', function() {
                const eventName = document.getElementById('modal-event-name').textContent;
                const ticketCount = document.getElementById('ticket-count').value;
                const comment = document.getElementById('event-comment').value;
                
                document.getElementById('register-modal').style.display = 'none';
                
                alert(`Вы успешно записались на мероприятие "${eventName}"!\nКоличество билетов: ${ticketCount}\nПодтверждение отправлено на ${userData.email}`);
                
                document.querySelectorAll('.register-btn').forEach(btn => {
                    if (btn.getAttribute('data-event') === eventName) {
                        btn.textContent = 'Уже записан';
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-secondary');
                        btn.disabled = true;
                    }
                });
                
                document.getElementById('ticket-count').value = '1';
                document.getElementById('event-comment').value = '';
                
                userEvents.unshift({
                    name: eventName,
                    date: new Date().toLocaleDateString('ru-RU'),
                    status: 'upcoming'
                });
            });
            
            window.addEventListener('click', function(e) {
                const modal = document.getElementById('register-modal');
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>