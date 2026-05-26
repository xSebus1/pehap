<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="main.css"> -->
    <style>
        :root {
            --primary: #F7D668;
            --secondary: #8368F7;
            --background: #D1F7F7;
            --radius: 0.3rem;
        }
        *{
            /* margin: 0; */
            /* padding: 0; */
            box-sizing: border-box;
        }
        body {
            font-family: 'Verdana', sans-serif;
            font-size: 13px;
            background: var(--background);
        }

        .projekt-1 {
            flex: 1;
            background-color: var(--secondary);
            border-radius: var(--radius);
        }
        .projekt-1 > hr {
            width: 40%;
        }
        .projekt-1 > h2{
            text-align: center;
            margin: 0;
            padding: 1rem 0 0.5rem 0;
           
        }
        .projekt-1 > h2::before{
            content: '📝';
        }

        .projekt-1>form {
            display: flex;
            width: 100%;
            padding: 0.5rem;
        }
        .projekt-1 > form > button{
            flex: 1;
            padding: 1rem;
            background-color: var(--background);
            border: 1px solid var(--primary);
            border-radius: var(--radius);
            cursor: pointer;
        }

        .projekt-1>form>.form-wrapper {
            width: 90%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-wrapper>label {
            flex: 1;
            justify-content: center;
            align-items: center;
        }
        p{
            margin: 0;
            color: var(--background);
        }
        .form-wrapper > label > input{
            padding: 0.5rem;
            width: 90%;
            border-radius: var(--radius);
            border: none;
        }
        h2{
            color: var(--background);
        }
    </style>
</head>

<body>


    <?php
    $err = '';
    $status = '';

    try {
        $conn = mysqli_connect("localhost", "root", "", "projekt");

        if (mysqli_connect_errno()) {
            throw new Exception('xd');
        } else {
            $status = "Połączono";
        }
    } catch (Exception $e) {
        $err =  $e->getMessage();
    }

    $xd = ($status == "Połączono") ? "Połączono" : "Nie Połączono";
    $xd2 = ($status == "Połączono") ? "connected.png" : "connfailed.png";

    ?>

    <section class="sticky-logic-operator">
        <section class="is-conn">
            <section class="hold">
                <img src="<?php echo htmlspecialchars($xd2); ?>">
                <h2 id="status"><?php echo htmlspecialchars($xd); ?></h2>
            </section>
            <section class="err-hold">
                <p id="error"><?php echo htmlspecialchars($err); ?></p>
            </section>
        </section>
    </section>

    <section class="projekt-1">
        <h2>Dodawanie Nowego Użytkownika</h2>
        <hr class="hr-1">

        <form action='main.php' method='POST'>
            <section class="form-wrapper">
                <label for='nazwa'>
                    <p>Podaj swoja nazwe:</p>
                    <input type='text' name='nazwa' id='nazwa' />
                </label>
                <label for='email'>
                    <p>Podaj swoj email:</p>
                    <input type='email' name='email' id='email' />
                </label>
                <label for='haslo'>
                    <p>Podaj swoje haslo:</p>
                    <input type='password' name='haslo' id='haslo' />
                </label>
            </section>
            <button name='insert' class="bt-1">Dodaj</button>
        </form>
    </section>
    <hr>
    <hr>
    <section class="projekt-1">
        <h2>Aktualizacja danych użytkownika</h2>
        <hr class="hr-1">
        <section class="projekt-2">
            <form action='main.php' method='POST'>
                <section class="form-wrapper">
                    <label for='id'>
                        <p>Podaj id</p>
                        <input type='number' name='id' id='id' />
                    </label>
                    <label for='newnazwa'>
                        <p>Aktualizuj swoją nazwe</p>
                        <input type='text' name='newnazwa' id='newnazwa' />
                    </label>
                    <label for='newemail'>
                        <p>Aktualizuj swoj email:</p>
                        <input type='newemail' name='newemail' id='newemail' />
                    </label>
                </section>

                <section id="bt-holder">
                    <button name="update" class="bt-1">Dodaj</button>
                </section>

            </form>
        </section>
    </section>

    <section class="projekt-1">
        <h2>Usunięcie użytkownika</h2>
        <hr class="hr-1">
        <section class="projekt-2">
            <form action='main.php' method='POST'>
                <section class="form-wrapper">
                    <label for='remid'>
                        <p>Podaj id</p>
                        <input type='number' name='remid' id='remid' />
                    </label>
                </section>

                <section id="bt-holder">
                    <button name="remove" class="bt-1">Usuń użytkownika</button>
                </section>

            </form>
        </section>
    </section>

    <section class="projekt-1">
        <h2>Dodanie nowego produktu</h2>
        <hr class="hr-1">
        <section class="projekt-2">
            <form action='main.php' method='POST'>
                <section class="form-wrapper">
                    <label for='nazwa'>
                        <p>Podaj nazwe</p>
                        <input type='text' name='nazwa' id='nazwa' />
                    </label>
                    <label for='opis'>
                        <p>Podaj opis</p>
                        <input type='text' name='opis' id='opis' />
                    </label>
                    <label for='cena'>
                        <p>Podaj cene</p>
                        <input type='number' step="any" name='cena' id='cena' />
                    </label>
                    <label for='kategoria'>
                        <p>Podaj kategorie</p>
                        <input type='text' name='kategoria' id='kategoria' />
                    </label>
                </section>

                <section id="bt-holder">
                    <button name="inserttwo" class="bt-1">Dodaj</button>
                </section>

            </form>
        </section>
    </section>

    <section class="projekt-1">
        <h2>Zaktualizowanie ceny produktu</h2>
        <hr class="hr-1">
        <section class="projekt-2">
            <form action='main.php' method='POST'>
                <section class="form-wrapper">
                    <label for='id'>
                        <p>Podaj id</p>
                        <input type='number' name='id' id='id' />
                    </label>
                    <label for='cena'>
                        <p>Aktualizuj cene</p>
                        <input type='number' step="0.01" name='cena' id='cena' />
                    </label>
                </section>

                <section id="bt-holder">
                    <button name="updatenew" class="bt-1">Dodaj</button>
                </section>

            </form>
        </section>
    </section>

    <section class="projekt-1">
        <h2>Usunięcie produktu z koszyka</h2>
        <hr class="hr-1">
        <section class="projekt-2">
            <form action='main.php' method='POST'>
                <section class="form-wrapper">
                    <label for='remid'>
                        <p>Podaj id</p>
                        <input type='number' name='remid' id='remid' />
                    </label>
                </section>

                <section id="bt-holder">
                    <button name="removenew" class="bt-1">Usun Produkt</button>
                </section>

            </form>
        </section>
    </section>

    <?php


    $sql = "SELECT * from uzytkownicy";
    $result = mysqli_query($conn, $sql);

    echo "<h2 class=\"h2\">Wszystkie Rekordy z Tabeli: Użytkownicy</h2>";
    echo "<hr class=\"hr-1\">";

    $className = "xd";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<p class=\"$className\"> Id:" . $row["id"] . " Nazwa " . $row["nazwa"] . " email: " . $row["email"] . "</p>";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['inserttwo'])) {
        $nazwa = $_POST['nazwa'];
        $opis = $_POST['opis'];
        $cena = $_POST['cena'];
        $kategoria = $_POST['kategoria'];

        $sql = "INSERT INTO produkty (nazwa, opis, cena, kategoria) VALUES ('$nazwa', '$opis', '$cena', '$kategoria')";
        mysqli_query($conn, $sql);

        header("Refresh:0");
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['insertnew'])) {
        $nazwa = $_POST['nazwa'];
        $email = $_POST['email'];
        $haslo = $_POST['haslo'];

        $sql = "INSERT INTO uzytkownicy (nazwa, email, haslo) VALUES ('$nazwa', '$email', '$haslo')";
        mysqli_query($conn, $sql);
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {

        $id = $_POST['id'];
        $newnazwa = $_POST['newnazwa'];
        $newemail = $_POST['newemail'];

        $sql = "UPDATE uzytkownicy SET nazwa = '$newnazwa', email = '$newemail' WHERE id = '$id'";
        mysqli_query($conn, $sql);
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updatenew'])) {

        $id = $_POST['id'];
        $cena = $_POST['cena'];

        $sql = "UPDATE produkty SET cena = '$cena' WHERE id = '$id'";
        mysqli_query($conn, $sql);
    }


    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove'])) {

        $remid = $_POST['remid'];
        $sql1 = "DELETE FROM koszyk WHERE id_uzytkownika = '$remid'";
        mysqli_query($conn, $sql1);

        $sql = "DELETE FROM uzytkownicy WHERE id = '$remid'";
        mysqli_query($conn, $sql);
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['removenew'])) {

        $remid = $_POST['remid'];
        $sql = "DELETE FROM koszyk WHERE id_koszyka = '$remid'";
        mysqli_query($conn, $sql);
    }


    echo "<h2 class=\"h2\">INNER JOINY</h2>";
    echo "<hr class=\"hr-1\">";


    $sql3 = "SELECT a.id_koszyka, b.nazwa, b.kategoria, b.cena from koszyk a INNER JOIN produkty b GROUP by a.id_koszyka";
    $result2 = mysqli_query($conn, $sql3);
    while ($row = mysqli_fetch_assoc($result2)) {
        echo "<p class=\"xd\">ID klienta: " . $row['id_koszyka'] . " Nazwa " . $row['nazwa'] . " Kategoria " . $row['kategoria'] . " Cena $" . $row['cena'] . "</p>";
    }

    echo "<h2 class=\"h2\">Lista Dostępnych Produktów</h2>";
    echo "<hr class=\"hr-1\">";

    $sql2 = "SELECT * FROM produkty where dostępność = 1";
    $result1 = mysqli_query($conn, $sql2);
    $data = [];

    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;' class=\"xd1\">";
    echo "<tr>
        <th>ID</th>
        <th>Nazwa</th>
        <th>Cena</th>
    </tr>";
    while ($row = mysqli_fetch_assoc($result1)) {

        if (!is_array($row) || empty($row)) {
            echo "<tr><td>Brak daty!</td></tr>";
            exit;
        }

        $id = htmlspecialchars($row["id"]);
        $nazwa = htmlspecialchars($row["nazwa"]);
        $cena = htmlspecialchars($row["cena"]);


        echo "
            <tr>
                <td>$id</td>
                <td>$nazwa</td>
                <td>$cena</td>
            </tr>
        ";
    }

    echo "</table>";



    ?>
</body>

</html>