<?php $pageTitle = 'Установка КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Установка и первый запуск КОМПАС-3D</h2>
        
        <h3>Где скачать программу?</h3>
        <p>КОМПАС-3D разработан компанией АСКОН. Для учебных целей доступна бесплатная версия 
        <strong>КОМПАС-3D Home</strong> или учебная лицензия. Официальный сайт: 
        <a href="https://ascon.ru" target="_blank">ascon.ru</a></p>
        
        <h3>Системные требования</h3>
        <ul>
            <li>Операционная система: Windows 10/11 (64-bit)</li>
            <li>Процессор: Intel Core i5 или аналог AMD</li>
            <li>Оперативная память: 8 ГБ (рекомендуется 16 ГБ)</li>
            <li>Свободное место на диске: 10 ГБ</li>
            <li>Видеокарта: поддержка OpenGL 3.3</li>
        </ul>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_download.png" alt="Страница загрузки КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 2. Официальная страница загрузки КОМПАС-3D</p>
        </div>

        <h3>Процесс установки</h3>
        <p>После скачивания установочного файла запустите его от имени администратора. 
        Следуйте инструкциям мастера установки:</p>
        <ol>
            <li>Примите лицензионное соглашение</li>
            <li>Выберите папку установки (по умолчанию: C:\Program Files\ASCON\KOMPAS-3D)</li>
            <li>Выберите компоненты для установки (рекомендуется полный набор)</li>
            <li>Дождитесь завершения установки (5-10 минут)</li>
            <li>Перезагрузите компьютер</li>
        </ol>
        <div class="media-block video-block">
            <h3>Видеоурок: Установка КОМПАС-3D</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/e929656d788606e104b1501898e017af/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 2. Пошаговая установка программы</p>
        </div>

        <div class="info-block">
            <h4>Совет</h4>
            <p>После установки запустите КОМПАС-3D и пройдите начальную настройку интерфейса. 
            Выберите профиль "Инженерное проектирование" для оптимального расположения панелей инструментов.</p>
        </div>
    </section>

    <nav class="section-nav">
        <a href="intro.php" class="btn">← Введение в КОМПАС-3D</a>
        <a href="interface.php" class="btn">Интерфейс программы →</a>
    </nav>
    </section>
</div>

<?php include '../../includes/footer.php'; ?>