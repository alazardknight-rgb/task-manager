<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — Планировщик страданий</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap-theme.min.css" integrity="sha384-6pzBo3FDv/PJ8r2KRkGHifhEocL+1X2rVCTTkUfGk7/0pbek5mMa1upzvWbrUbOZ" crossorigin="anonymous">

    <!-- Latest compiled and minified JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>
    <style>
        .header{
            background-color: #f7f8fd;
            height: 100px;
            border-bottom: 1px #000 solid;
            padding: 20px;
        }
        .header-title{
            text-align: left;
        }
        .header-title-text{
            margin: 0;
        }
        .header-img{
            text-align: right;
        }
        .tasks-button{
            background-color: #2059da;
            color: #fff;
            font-size: 16px;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #000;
        }
        .task-button{
            background-color: #fefefe;
            color: #13131c;
            font-size: 16px;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #000
        }
        .tasks-body{
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .tasks-select{
            padding: 10px;
            background-color: #fff;
            border-radius: 3px;
        }
        .type-placeholder{
            padding: 10px;
            background-color: #fff;
            border-radius: 3px;
        }
    </style>
</head>
<body>
<div class="container-fluid header" >
    <div class="row">
        <div class="col-md-1 header-img"><img src="file:///C:/Users/%D0%A1%D0%B5%D1%80%D0%B3%D0%B5%D0%B9%20%D0%A1%D0%B0%D0%BF%D0%BE%D0%BD%D1%8E%D0%BA/Pictures/task-manager.png"> </div>
        <div class="col-md-11 header-title"> <h1 class="header-title-text"> Список Задач</h1></div>
    </div>
</div>
<div class="container tasks-body" >
    <form class="row">
        <div class="col-md-3"> <button class="tasks-button" >Задачи</button></div>
        <div class="col-md-3"> <button class="task-button">Добавить Задачу</button></div>
        <div class="col-md-3"> <select class="tasks-select"><option>Сортировка: новые сначала</option></select></div>
        <div class="col-md-3"> <input type="text" placeholder="Поиск по названию..." name="search"></div>
    </form>
    <div class="row"></div>
</div>
<div class="container tasks-body">
    <div class="col-md-12 header-title tasks-button"> <h1>Подготовить отчёт по проэкту</h1> <h2>Необходимо подготовить итоговый отчет по проекту за ноябрь, включив основные метрики
            и выводы.</h2></div>
</div>

</div>
<div>
    <div class="container tasks-body">
        <div class="col-md-12 header-title tasks-button"> <h1>Обновить зависимости</h1> <h2>Обновить версии всех зависимостей в проекте и проверить работоспособность.</h2></div>
    </div>
</div>
<div>
    <div class="container tasks-body">
        <div class="col-md-12 header-title tasks-button"> <h1>Исправить ошибку на сайте</h1> <h2>Починить отображение блока на мобильных устройствах.</h2></div>
    </div>
</div>
<div>
    <div class="container tasks-body2">
        <div class="col-md-12 header-title tasks-button"> <h1 >Подготовить презентацию</h1> <h2 >Сделать презентацию по новому функционалу продукта.</h2></div>
    </div>
</div>
</body>
</html>