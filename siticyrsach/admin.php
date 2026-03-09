<?php
require_once 'db.php';

$recentUsers = $pdo->query("SELECT name, email, created_at FROM users ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки на мероприятия - Админ-панель</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<header>
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <span class="logo-text">Гид Сити Центр | Админ</span>
            </div>
            <div class="admin-info">
                <div class="admin-name">Администратор</div>
                <button class="button"> <a href="avtoriz.php">Выйти</a></button>
            </div>
        </div>
    </div>
</header>

<main class="container">
    <div class="stats">
        <div class="stat-card stat-new">
            <div class="stat-icon">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div class="stat-info">
                <h3>24</h3>
                <p>Новых заявок</p>
            </div>
        </div>
        
        <div class="stat-card stat-confirmed">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>156</h3>
                <p>Подтверждено</p>
            </div>
        </div>
        
        <div class="stat-card stat-pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>8</h3>
                <p>Ожидают ответа</p>
            </div>
        </div>
        
        <div class="stat-card stat-cancelled">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-info">
                <h3>12</h3>
                <p>Отменено</p>
            </div>
        </div>
    </div>
    
    <div class="filters">
        <div class="filter-group">
            <label for="filter-event">Мероприятие</label>
            <select id="filter-event">
                <option value="">Все мероприятия</option>
                <option value="art">Выставка современного искусства</option>
                <option value="music">Джазовый вечер на набережной</option>
                <option value="eco">Эко-марафон "Чистый город"</option>
                <option value="tech">Основы графического дизайна</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="filter-status">Статус заявки</label>
            <select id="filter-status">
                <option value="">Все статусы</option>
                <option value="new">Новые</option>
                <option value="confirmed">Подтвержденные</option>
                <option value="pending">Ожидающие</option>
                <option value="cancelled">Отмененные</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="filter-date">Дата мероприятия</label>
            <input type="date" id="filter-date">
        </div>
        
        <button class="filter-btn" id="apply-filters">
            <i class="fas fa-filter"></i> Применить фильтры
        </button>
        <button class="filter-btn" id="reset-filters" style="background-color: #95a5a6;">
            <i class="fas fa-redo"></i> Сбросить
        </button>
    </div>
    
    <div class="applications-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Мероприятие</th>
                    <th>Дата мероприятия</th>
                    <th>Дата заявки</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#00001</td>
                    <td>Иван Петров</td>
                    <td>Выставка современного искусства</td>
                    <td>25.10.2025</td>
                    <td>20.10.2025</td>
                    <td><span class="status status-new">Новая</span></td>
                    <td class="actions">
                        <button class="action-btn btn-confirm confirm-btn" data-id="00123">
                            <i class="fas fa-check"></i> Принять
                        </button>
                        <button class="action-btn btn-details details-btn" data-id="00123">
                            <i class="fas fa-eye"></i> Детали
                        </button>
                    </td>
                </tr>
                
                <tr>
                    <td>#00002</td>
                    <td>Анна Смирнова</td>
                    <td>Джазовый вечер на набережной</td>
                    <td>28.10.2025</td>
                    <td>19.10.2025</td>
                    <td><span class="status status-confirmed">Подтверждена</span></td>
                    <td class="actions">
                        <button class="action-btn btn-cancel cancel-btn" data-id="00122">
                            <i class="fas fa-times"></i> Отменить
                        </button>
                        <button class="action-btn btn-details details-btn" data-id="00122">
                            <i class="fas fa-eye"></i> Детали
                        </button>
                    </td>
                </tr>
                
                <tr>
                    <td>#00003</td>
                    <td>Сергей Иванов</td>
                    <td>Эко-марафон "Чистый город"</td>
                    <td>05.11.2025</td>
                    <td>18.10.2025</td>
                    <td><span class="status status-pending">Ожидает</span></td>
                    <td class="actions">
                        <button class="action-btn btn-confirm confirm-btn" data-id="00121">
                            <i class="fas fa-check"></i> Принять
                        </button>
                        <button class="action-btn btn-cancel cancel-btn" data-id="00121">
                            <i class="fas fa-times"></i> Отклонить
                        </button>
                    </td>
                </tr>
                
                <tr>
                    <td>#00004</td>
                    <td>Мария Сидорова</td>
                    <td>Основы графического дизайна</td>
                    <td>12.11.2025</td>
                    <td>17.10.2025</td>
                    <td><span class="status status-cancelled">Отменена</span></td>
                    <td class="actions">
                        <button class="action-btn btn-details details-btn" data-id="00120">
                            <i class="fas fa-eye"></i> Детали
                        </button>
                    </td>
                </tr>
                
                <tr>
                    <td>#00005</td>
                    <td>Алексей Козлов</td>
                    <td>Выставка современного искусства</td>
                    <td>25.10.2025</td>
                    <td>16.10.2025</td>
                    <td><span class="status status-new">Новая</span></td>
                    <td class="actions">
                        <button class="action-btn btn-confirm confirm-btn" data-id="00119">
                            <i class="fas fa-check"></i> Принять
                        </button>
                        <button class="action-btn btn-details details-btn" data-id="00119">
                            <i class="fas fa-eye"></i> Детали
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>#00006</td>
                    <td>Елена Николаева</td>
                    <td>Джазовый вечер на набережной</td>
                    <td>28.10.2025</td>
                    <td>15.10.2025</td>
                    <td><span class="status status-confirmed">Подтверждена</span></td>
                    <td class="actions">
                        <button class="action-btn btn-cancel cancel-btn" data-id="00118">
                            <i class="fas fa-times"></i> Отменить
                        </button>
                        <button class="action-btn btn-details details-btn" data-id="00118">
                            <i class="fas fa-eye"></i> Детали
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<div id="application-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Детали заявки #<span id="modal-app-id"></span></h3>
            <button class="close-modal">&times;</button>
        </div>
        
        <div class="application-details">
            <div class="detail-item">
                <div class="detail-label">Имя участника</div>
                <div class="detail-value" id="modal-name">Иван Петров</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Email</div>
                <div class="detail-value" id="modal-email">ivan.petrov@example.com</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Телефон</div>
                <div class="detail-value" id="modal-phone">+7 (912) 345-67-89</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Мероприятие</div>
                <div class="detail-value" id="modal-event">Выставка современного искусства</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Дата мероприятия</div>
                <div class="detail-value" id="modal-event-date">25 октября 2025, 18:00</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Место проведения</div>
                <div class="detail-value" id="modal-location">Галерея "Современник", ул. Центральная, 12</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Дата заявки</div>
                <div class="detail-value" id="modal-app-date">20 октября 2025, 14:32</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Статус</div>
                <div class="detail-value">
                    <span class="status status-new" id="modal-status">Новая</span>
                </div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Количество билетов</div>
                <div class="detail-value" id="modal-tickets">2</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Стоимость</div>
                <div class="detail-value" id="modal-price">Бесплатно</div>
            </div>
        </div>
        
        <div class="comments">
            <div class="detail-label">Комментарий участника</div>
            <div class="detail-value" id="modal-comment">Хотелось бы узнать, будет ли возможность приобрести картины на выставке?</div>
            
            <div class="detail-label">Комментарий администратора</div>
            <textarea id="admin-comment" placeholder="Добавьте комментарий (необязательно)"></textarea>
        </div>
        
        <div class="modal-actions">
            <button class="action-btn btn-confirm" id="modal-confirm-btn" style="flex: 1;">
                <i class="fas fa-check"></i> Подтвердить заявку
            </button>
            <button class="action-btn btn-cancel" id="modal-cancel-btn" style="flex: 1;">
                <i class="fas fa-times"></i> Отклонить заявку
            </button>
            <button class="action-btn btn-details" id="modal-close-btn" style="flex: 1; background-color: #95a5a6;">
                Закрыть
            </button>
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
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.logout-btn').addEventListener('click', function() {
            if (confirm('Вы уверены, что хотите выйти из админ-панели?')) {
                alert('Вы вышли из системы. Перенаправление...');
            }
        });
        
        document.getElementById('export-btn').addEventListener('click', function() {
            alert('Данные экспортированы в формате Excel');
        });
        
        document.getElementById('apply-filters').addEventListener('click', function() {
            const eventFilter = document.getElementById('filter-event').value;
            const statusFilter = document.getElementById('filter-status').value;
            const dateFilter = document.getElementById('filter-date').value;
            alert(`Фильтры применены:\nМероприятие: ${eventFilter || 'все'}\nСтатус: ${statusFilter || 'все'}\nДата: ${dateFilter || 'все'}`);
        });
        
        document.getElementById('reset-filters').addEventListener('click', function() {
            document.getElementById('filter-event').value = '';
            document.getElementById('filter-status').value = '';
            document.getElementById('filter-date').value = '';
            alert('Фильтры сброшены');
        });
        
        document.querySelectorAll('.confirm-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const appId = this.getAttribute('data-id');
                confirmApplication(appId);
            });
        });
        
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const appId = this.getAttribute('data-id');
                cancelApplication(appId);
            });
        });
        
        document.querySelectorAll('.details-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const appId = this.getAttribute('data-id');
                showApplicationDetails(appId);
            });
        });
        
        const modal = document.getElementById('application-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal, #modal-close-btn');
        
        closeModalButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        });
        
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
        
        document.getElementById('modal-confirm-btn').addEventListener('click', function() {
            const appId = document.getElementById('modal-app-id').textContent;
            confirmApplication(appId);
            modal.style.display = 'none';
        });
        
        document.getElementById('modal-cancel-btn').addEventListener('click', function() {
            const appId = document.getElementById('modal-app-id').textContent;
            cancelApplication(appId);
            modal.style.display = 'none';
        });
    });
    
    function confirmApplication(appId) {
        if (confirm(`Подтвердить заявку #${appId}?`)) {
            const row = document.querySelector(`button[data-id="${appId}"]`).closest('tr');
            const statusCell = row.querySelector('.status');
            statusCell.textContent = 'Подтверждена';
            statusCell.className = 'status status-confirmed';
            
            const actionsCell = row.querySelector('.actions');
            actionsCell.innerHTML = `
                <button class="action-btn btn-cancel cancel-btn" data-id="${appId}">
                    <i class="fas fa-times"></i> Отменить
                </button>
                <button class="action-btn btn-details details-btn" data-id="${appId}">
                    <i class="fas fa-eye"></i> Детали
                </button>
            `;
            
            actionsCell.querySelector('.cancel-btn').addEventListener('click', function() {
                cancelApplication(appId);
            });
            
            actionsCell.querySelector('.details-btn').addEventListener('click', function() {
                showApplicationDetails(appId);
            });
            
            updateStats();
            
            alert(`Заявка #${appId} подтверждена. Уведомление отправлено участнику.`);
        }
    }
    
    function cancelApplication(appId) {
        if (confirm(`Отклонить заявку #${appId}?`)) {
            const row = document.querySelector(`button[data-id="${appId}"]`).closest('tr');
            const statusCell = row.querySelector('.status');
            statusCell.textContent = 'Отменена';
            statusCell.className = 'status status-cancelled';
            

            const actionsCell = row.querySelector('.actions');
            actionsCell.innerHTML = `
                <button class="action-btn btn-details details-btn" data-id="${appId}">
                    <i class="fas fa-eye"></i> Детали
                </button>
            `;
            

            actionsCell.querySelector('.details-btn').addEventListener('click', function() {
                showApplicationDetails(appId);
            });
            

            updateStats();
            
            alert(`Заявка #${appId} отклонена. Уведомление отправлено участнику.`);
        }
    }

    function showApplicationDetails(appId) {
        const app = applications[appId] || {
            name: "Неизвестно",
            email: "Неизвестно",
            phone: "Неизвестно",
            event: "Неизвестно",
            eventDate: "Неизвестно",
            location: "Неизвестно",
            appDate: "Неизвестно",
            status: "new",
            tickets: 1,
            price: "Неизвестно",
            comment: "Нет комментария"
        };
        document.getElementById('modal-app-id').textContent = appId;
        document.getElementById('modal-name').textContent = app.name;
        document.getElementById('modal-email').textContent = app.email;
        document.getElementById('modal-phone').textContent = app.phone;
        document.getElementById('modal-event').textContent = app.event;
        document.getElementById('modal-event-date').textContent = app.eventDate;
        document.getElementById('modal-location').textContent = app.location;
        document.getElementById('modal-app-date').textContent = app.appDate;
        document.getElementById('modal-tickets').textContent = app.tickets;
        document.getElementById('modal-price').textContent = app.price;
        document.getElementById('modal-comment').textContent = app.comment;
        

        const statusElement = document.getElementById('modal-status');
        statusElement.textContent = getStatusText(app.status);
        statusElement.className = `status status-${app.status}`;
        
        document.getElementById('application-modal').style.display = 'flex';
    }
    

    function getStatusText(statusCode) {
        switch(statusCode) {
            case 'new': return 'Новая';
            case 'confirmed': return 'Подтверждена';
            case 'pending': return 'Ожидает';
            case 'cancelled': return 'Отменена';
                            default: return 'Неизвестно';
        }
    }
    
    function updateStats() {

        let newCount = 0;
        let confirmedCount = 0;
        let pendingCount = 0;
        let cancelledCount = 0;
        
        document.querySelectorAll('tbody tr').forEach(row => {
            const statusElement = row.querySelector('.status');
            if (statusElement) {
                const statusText = statusElement.textContent.trim();
                
                if (statusText === 'Новая') newCount++;
                else if (statusText === 'Подтверждена') confirmedCount++;
                else if (statusText === 'Ожидает') pendingCount++;
                else if (statusText === 'Отменена') cancelledCount++;
            }
        });
        

        document.querySelector('.stat-new .stat-info h3').textContent = newCount;
        document.querySelector('.stat-confirmed .stat-info h3').textContent = confirmedCount;
        document.querySelector('.stat-pending .stat-info h3').textContent = pendingCount;
        document.querySelector('.stat-cancelled .stat-info h3').textContent = cancelledCount;
        
        const total = newCount + confirmedCount + pendingCount + cancelledCount;
        console.log(`Обновлена статистика: всего ${total} заявок`);
    }
    
    updateStats();
</script>
</body>
</html>