<?php
$polaczenie = mysqli_connect("localhost", "root", "", "wedkowanie");
mysqli_set_charset($polaczenie, "utf8");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wędkowanie</title>
    <link rel="stylesheet" href="styl_1.css">
</head>
<body>
    <header>
        <h1>Portal dla wędkarzy</h1>
    </header>

    <section id="lewy1">
        <h3>Ryby zamieszkujące rzeki</h3>
        <ol>
            <?php
            $wynik = mysqli_query($polaczenie, "SELECT ryby.nazwa, lowisko.akwen, lowisko.wojewodztwo FROM ryby JOIN lowisko ON ryby.id = lowisko.ryby_id WHERE lowisko.rodzaj = 3");
            while ($wiersz = mysqli_fetch_row($wynik)) {
                echo "<li>" . $wiersz[0] . " pływa w rzecze " . $wiersz[1] . ", " . $wiersz[2] . "</li>";
            }
            ?>
        </ol>
    </section>

    <section id="lewy2">
        <h3>Ryby drapieżne naszych wód</h3>
        <table>
            <tr>
                <th>L.p.</th>
                <th>Gatunek</th>
                <th>Występowanie</th>
            </tr>
            <?php
            $wynik = mysqli_query($polaczenie, "SELECT id, nazwa, wystepowanie FROM Ryby WHERE styl_zycia = 1");
            while ($wiersz = mysqli_fetch_row($wynik)) {
                echo "<tr>";
                echo "<td>" . $wiersz[0] . "</td>";
                echo "<td>" . $wiersz[1] . "</td>";
                echo "<td>" . $wiersz[2] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <section id="prawy">
        <img src="ryba1.jpg" alt="Sum"><br>
        <a href="kwerendy.txt">Pobierz kwerendy</a>
    </section>

    <footer>
        <p>Stronę wykonał: Wiktor Kargol</p>
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>