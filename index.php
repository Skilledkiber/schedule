<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Графік чергування</title>
    <style>
        table {
            border-collapse: collapse;
        }
    </style>
</head>

<body>
    <?php
    $grafik7i = ["09:00", "10:00", "11:00", "12:00", "13:00"];
    $grafik10g = ["10:00", "11:00", "12:00", "13:00", "14:00"];
    $grafik6a = ["11:00", "12:00", "13:00", "14:00", "15:00"];

    session_start();

    if (!isset($_SESSION["students"])) {
        $_SESSION["students"] = [
            ["Максим", "7-І"],
            ["Боря", "6-А"],
            ["Ярік", "7-І"],
            ["Даня", "10-Г"],
            ["Оля", "6-А"],
            ["Даша", "10-Г"],
            ["Андрій", "7-І"],
        ];
    } // додавати тільки тоді коли їх немає

    if(isset ($_POST['name'],$_POST['class']) && !empty($_POST['name']) && !empty($_POST['class'])) {
        $_SESSION["students"][] = [$_POST['name'], $_POST['class']];
    }
    ?>
    <form action="" method="post">
        <table border>
            <thead>
                <tr>
                    <th rowspan="2">Ім'я</th>
                    <th rowspan="2">Клас</th>
                    <th colspan="5">Графік</th>
                </tr>
                <tr>
                    <th>понеділок</th>
                    <th>вівторок</th>
                    <th>середа</th>
                    <th>четвер</th>
                    <th>п'ятниця</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($_SESSION["students"] as $key => $student) {
                    echo "<tr>";
                    echo "<td>" . $student[0] . "</td>";
                    echo "<td>" . $student[1] . "</td>";
                    $grafik = [];
                    if ($student[1] === "6-А") {
                        $grafik = $grafik6a;
                    } else if ($student[1] === "10-Г") {
                        $grafik = $grafik10g;
                    } else if ($student[1] === "7-І") {
                        $grafik = $grafik7i;
                    }
                    foreach ($grafik as $time) {
                        echo "<td>" . $time . "</td>";
                    }
                    echo "<td>" . '<button type="submit" name="minus" value=' . $key . '>-</button>' . "</td>";
                    if (isset($_POST['minus'])) {
                        echo "<pre>";
                        unset($_SESSION["students"][$_POST['minus']]);
                        header("Location: index.php");
                    }
                    echo "</tr>";
                }


                ?>
            </tbody>
        </table>
    </form>
    <h2>Додати нового учня</h2>
    <form action="" method="post">
        <input type="text" name="name" required>
        <select name="class" required>
            <option value="" selected disabled>Клас</option>
            <option value="7-І">7-І</option>
            <option value="6-А">6-А</option>
            <option value="10-Г">10-Г</option>
        </select>
        <button type="submit">Додати</button>
    </form>
</body>

</html>