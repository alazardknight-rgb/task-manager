<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — Планировщик страданий</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css"
          integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap-theme.min.css"
          integrity="sha384-6pzBo3FDv/PJ8r2KRkGHifhEocL+1X2rVCTTkUfGk7/0pbek5mMa1upzvWbrUbOZ" crossorigin="anonymous">

    <!-- Latest compiled and minified JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"
            integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd"
            crossorigin="anonymous"></script>
    <style>
        .header {
            background-color: #f7f8fd;
            height: 100px;
            border-bottom: 1px #000 solid;
            padding: 20px;
        }

        .header-title {
            text-align: left;
        }

        .header-title-text {
            margin: 0;
        }

        .header-img {
            text-align: right;
        }

        .tasks-button {
            background-color: #2059da;
            color: #fff;
            font-size: 16px;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #000;
        }

        .task-button {
            background-color: #fefefe;
            color: #13131c;
            font-size: 16px;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #000
        }

        .tasks-body {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .tasks-select {
            padding: 10px;
            background-color: #fff;
            border-radius: 3px;
        }

        .type-placeholder {
            padding: 10px;
            background-color: #fff;
            border-radius: 3px;
        }

        .task-card__wrapper {
            padding: 0 10px;
        }

        .task-card {
            border: 2px solid #f2f2f2;
            border-radius: 5px;
            padding: 10px;
        }

        .task-card__title {
            padding: 0;
            padding-bottom: 10px;
            margin: 0;
        }

        ul.task-card-actions {
            padding: 0;
            display: flex;
            list-style: none;
        }

        .task-card-actions__item {
            border-left: 1px solid #000;
            margin-right: 30px;
            padding-left: 10px;
            display: flex;
            align-items: center;
        }

        .task-card-actions__img {
            width: 24px;
        }

        .task-card-actions__item:nth-child(1) {
            border: 0;
        }

        .task-card__text {
            font-size: 20px;
        }

        .task-card {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container-fluid header">
    <div class="row">
        <div class="col-md-1 header-img"><img
                    src="file:///C:/Users/%D0%A1%D0%B5%D1%80%D0%B3%D0%B5%D0%B9%20%D0%A1%D0%B0%D0%BF%D0%BE%D0%BD%D1%8E%D0%BA/Pictures/task-manager.png">
        </div>
        <div class="col-md-11 header-title"><h1 class="header-title-text"> Список Задач</h1></div>
    </div>
</div>
<div class="container tasks-body">
    <form class="row">
        <div class="col-md-3">
            <button class="tasks-button">Задачи</button>
        </div>
        <div class="col-md-3">
            <button class="task-button js-addTask">Добавить Задачу</button>
        </div>
        <div class="col-md-3"><select class="tasks-select">
                <option>Сортировка: новые сначала</option>
            </select></div>
        <div class="col-md-3"><input type="text" placeholder="Поиск по названию..." name="search"></div>
    </form>
    <div class="row"></div>
</div>
<div class="container">
    <div class="row js-taskList">
        <div class="task-card">
            <h3 class="task-card__title">Подготовить отчёт по проэкту</h3>
            <div class="row">
                <ul class="task-card-actions">
                    <li class="task-card-actions__item">
                        <i>
                            <img src="/img/calendar.png" class="task-card-actions__img" alt="">
                        </i>
                        <span>
                                Постановлено: <span class="js-date">24.11.2025</span>
                            </span>
                    </li>
                    <li class="task-card-actions__item">
                        <i>
                            <img src="/img/flag.png" class="task-card-actions__img" alt="">
                        </i>
                        <span>
                                Завершить: <span class="js-end">24.11.2025</span>
                            </span>
                    </li>
                </ul>
            </div>
            <p class="task-card__text">
                Необходимо подготовить итоговый отчет по проекту за ноябрь, включив основные метрики
                и выводы.
            </p>
            <div class="row">
                <ul class="task-card-actions">
                    <li class="task-card-actions__item">
                        <i>
                            <img src="/img/client.png" class="task-card-actions__img" alt="">
                        </i>
                        <span>
                                Иван Петров
                            </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
    const modal = '<div class="task-card">    <h3 class="task-card__title">Подготовить отчёт по проэкту</h3>    <div class="row">        <ul class="task-card-actions">            <li class="task-card-actions__item">                <i>                    <img src="/img/calendar.png" class="task-card-actions__img" alt="">                </i>                <span>                                Постановлено: <span class="js-date">24.11.2025</span>                            </span>            </li>            <li class="task-card-actions__item">                <i>                    <img src="/img/flag.png" class="task-card-actions__img" alt="">                </i>                <span>                                Завершить: <span class="js-end">24.11.2025</span>                            </span>            </li>        </ul>    </div>    <p class="task-card__text">        Необходимо подготовить итоговый отчет по проекту за ноябрь, включив основные метрики        и выводы.    </p>    <div class="row">        <ul class="task-card-actions">            <li class="task-card-actions__item">                <i>                    <img src="/img/client.png" class="task-card-actions__img" alt="">                </i>                <span>                                Иван Петров                            </span>            </li>        </ul>    </div></div>';
    document.addEventListener('DOMContentLoaded', function () {
        jQuery('.js-addTask').on('click', function (e) {
            e.preventDefault();
            jQuery('.js-taskList').append(modal)
        })
    })
</script>

</body>
</html>