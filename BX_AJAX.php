<?
// Подключаем пролог ядра Bitrix — инициализируем базовую инфраструктуру фреймворка
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Устанавливаем заголовок страницы в интерфейсе
$APPLICATION->SetTitle("AJAX");

// Инициализируем JavaScript-ядро Bitrix, подключаем модуль 'ajax' для работы с AJAX-запросами
CJSCore::Init(array('ajax'));

// Задаём уникальный идентификатор для AJAX-формы (сеанс/сессия AJAX-взаимодействия)
$sidAjax = 'testAjax';

// Проверяем, пришёл ли запрос с параметром 'ajax_form' и совпадает ли его значение с ожидаемым идентификатором
if (isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax) {
    // Останавливаем буферизацию вывода — начинаем отдавать чистый ответ без лишнего HTML
    $GLOBALS['APPLICATION']->RestartBuffer();

    // Формируем JSON-ответ в формате, понятном JavaScript (Bitrix-функция для конвертации PHP-массива в JS-объект)
    echo CUtil::PhpToJSObject(array(
        'RESULT' => 'HELLO',  // Основное поле результата
        'ERROR'  => ''      // Поле для ошибок (пусто — значит, ошибок нет)
    ));

    // Завершаем выполнение скрипта — отдаём только JSON и ничего больше
    die();
}
?>

<!-- HTML-разметка: контейнер для отображения результата и индикатора загрузки -->
<div class="group">
    <div id="block"></div>          <!-- Блок, куда будет выведен результат AJAX-запроса -->
    <div id="process">wait ... </div> <!-- Индикатор загрузки (показывается во время ожидания ответа) -->
</div>

<script>
    // Включаем режим отладки для BX-библиотеки (вывод информации в консоль браузера)
    window.BXDEBUG = true;

    // Функция, запускающая AJAX-запрос
    function DEMOLoad() {
        // Скрываем блок с результатом (пока ответа нет)
        BX.hide(BX("block"));
        // Показываем индикатор загрузки
        BX.show(BX("process"));
        // Отправляем AJAX-запрос на текущий URL с параметром ajax_form=testAjax
        // При получении ответа вызываем функцию DEMOResponse
        BX.ajax.loadJSON(
            '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>',
            DEMOResponse
        );
    }

    // Обработчик ответа от сервера
    function DEMOResponse(data) {
        // Выводим ответ в консоль для отладки
        BX.debug('AJAX-DEMOResponse ', data);
        // Вставляем поле RESULT из ответа в HTML-блок
        BX("block").innerHTML = data.RESULT;
        // Показываем блок с результатом
        BX.show(BX("block"));
        // Скрываем индикатор загрузки
        BX.hide(BX("process"));

        // Генерируем кастомное событие 'DEMOUpdate' для блока с результатом
        BX.onCustomEvent(
            BX(BX("block")),
            'DEMOUpdate'
        );
    }

    // Код, выполняющийся после полной загрузки DOM
    BX.ready(function() {
        /*
        // Пример подписки на кастомное событие (закомментирован)
        // При срабатывании события 'DEMOUpdate' перезагружает страницу
        BX.addCustomEvent(BX("block"), 'DEMOUpdate', function() {
            window.location.href = window.location.href;
        });
        */

        // Изначально скрываем оба блока (результат и индикатор)
        BX.hide(BX("block"));
        BX.hide(BX("process"));

        // Назначаем обработчик клика на элементы с классом 'css_ajax' в пределах document.body
        BX.bindDelegate(
            document.body,
            'click',
            { className: 'css_ajax' },
            function(e) {
                // Корректируем объект события для кросс-браузерности
                if (!e) e = window.event;

                // Запускаем AJAX-запрос
                DEMOLoad();

                // Препятствуем стандартному поведению элемента (например, переходу по ссылке)
                return BX.PreventDefault(e);
            }
        );
    });
</script>

<!-- Элемент, при клике на который запускается AJAX-запрос -->
<div class="css_ajax">click Me</div>

<?
// Подключаем эпилог ядра Bitrix — завершаем работу с инфраструктурой фреймворка
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
