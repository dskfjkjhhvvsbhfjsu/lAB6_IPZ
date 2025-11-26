<!DOCTYPE html>
<html>
<head>
    <title>Система управління студентами</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-section {
            background: #f9f9f9;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        input[type="text"], input[type="submit"] {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .success {
            color: green;
            padding: 10px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
        }
        .error {
            color: red;
            padding: 10px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Система управління студентами</h1>

        <!-- Форма для додавання студента -->
        <div class="form-section">
            <h2>➕ Додати нового студента</h2>
            <form method="POST">
                <input type="text" name="first_name" placeholder="Ім'я" required>
                <input type="text" name="last_name" placeholder="Прізвище" required>
                <input type="text" name="student_group" placeholder="Група">
                <input type="text" name="hobby" placeholder="Хобі">
                <input type="text" name="programming_languages" placeholder="Мови програмування">
                <br>
                <input type="submit" name="add_student" value="Додати студента">
            </form>
        </div>

        <!-- Форма для пошуку -->
        <div class="form-section">
            <h2>🔍 Пошук студентів</h2>
            <form method="GET">
                <input type="text" name="search_group" placeholder="Введіть групу для пошуку">
                <input type="submit" value="Шукати">
                <input type="submit" name="show_all" value="Показати всіх">
            </form>
        </div>

        <?php
        // Параметри підключення до БД
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "student_db";

        // Створення з'єднання
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Перевірка з'єднання
        if ($conn->connect_error) {
            die("<div class='error'>Помилка з'єднання: " . $conn->connect_error . "</div>");
        }

        // Обробка форми додавання студента
        if (isset($_POST['add_student'])) {
            $first_name = $conn->real_escape_string($_POST['first_name']);
            $last_name = $conn->real_escape_string($_POST['last_name']);
            $group = $conn->real_escape_string($_POST['student_group']);
            $hobby = $conn->real_escape_string($_POST['hobby']);
            $prog_langs = $conn->real_escape_string($_POST['programming_languages']);

            $sql = "INSERT INTO students (first_name, last_name, student_group, hobby, programming_languages)
                    VALUES ('$first_name', '$last_name', '$group', '$hobby', '$prog_langs')";

            if ($conn->query($sql) === TRUE) {
                echo "<div class='success'>✅ Студента успішно додано!</div>";
            } else {
                echo "<div class='error'>❌ Помилка: " . $conn->error . "</div>";
            }
        }

        // Обробка форми пошуку
        $search_condition = "";
        if (isset($_GET['search_group']) && !empty($_GET['search_group'])) {
            $search_group = $conn->real_escape_string($_GET['search_group']);
            $search_condition = "WHERE student_group LIKE '%$search_group%'";
            $title_suffix = " (група: $search_group)";
        } else {
            $title_suffix = "";
        }

        // Видалення студента
        if (isset($_GET['delete_id'])) {
            $delete_id = intval($_GET['delete_id']);
            $sql = "DELETE FROM students WHERE student_id = $delete_id";
            
            if ($conn->query($sql) === TRUE) {
                echo "<div class='success'>✅ Студента успішно видалено!</div>";
            } else {
                echo "<div class='error'>❌ Помилка при видаленні: " . $conn->error . "</div>";
            }
        }

        // Вивід результатів у вигляді таблиці
        echo "<h2>📋 Список студентів$title_suffix:</h2>";

        $sql = "SELECT * FROM students $search_condition ORDER BY student_id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Ім'я</th>
                    <th>Прізвище</th>
                    <th>Група</th>
                    <th>Хобі</th>
                    <th>Мови програмування</th>
                    <th>Дії</th>
                  </tr>";
            
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["student_id"] . "</td>";
                echo "<td>" . $row["first_name"] . "</td>";
                echo "<td>" . $row["last_name"] . "</td>";
                echo "<td>" . $row["student_group"] . "</td>";
                echo "<td>" . $row["hobby"] . "</td>";
                echo "<td>" . $row["programming_languages"] . "</td>";
                echo "<td><a href='?delete_id=" . $row["student_id"] . "' onclick='return confirm(\"Видалити студента?\")'>🗑️ Видалити</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Статистика
            echo "<p><strong>Всього студентів:</strong> " . $result->num_rows . "</p>";
        } else {
            echo "<div class='error'>😞 Студентів не знайдено.</div>";
        }

        // Закриття з'єднання
        $conn->close();
        ?>
    </div>
</body>
</html>