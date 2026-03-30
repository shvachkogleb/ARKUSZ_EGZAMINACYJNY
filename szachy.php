<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOŁO SZACHOWE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <em><h2>Koło szachowe gambit piona</h2></em>
    </header>
    <main>
        <div class="wspolny">
            <div class="lewy">
                <h4>Polecane linki</h4>
                <ul>
                    <li><a href="kw1.png">kwerenda1</a></li>
                    <li><a href="kw2.png">kwerenda2</a></li>
                    <li><a href="kw3.png">kwerenda3</a></li>
                    <li><a href="kw4.png">kwerenda4</a></li>
                </ul>
                <img src="logo.png" alt="Logo koła">
            </div>
            <div class="prawy">
                <h3>Najlepsi gracze naszego koła</h3>
                <table>
                    <tr>
                        <th>Pozycja</th>
                        <th>Pseudonim</th>
                        <th>Tytuł</th>
                        <th>Ranking</th>
                        <th>Klasa</th>
                    </tr>
                    <?php


                    $connect = mysqli_connect("localhost","root","","szachy");
                    
                    $zapytanie = mysqli_query($connect,"select pseudonim, tytul, ranking, klasa from zawodnicy where ranking > 2787 order by ranking DESC;");
                    

                    $i = 1;
                    while ($row = mysqli_fetch_array($zapytanie)) {
                        echo "<tr>"
                            . "<td>" . $i . "</td>"
                            . "<td>" . $row['pseudonim'] . "</td>"
                            . "<td>" . $row['tytul'] . "</td>"
                            . "<td>" . $row['ranking'] . "</td>"
                            . "<td>" . $row['klasa'] . "</td>"
                            . "</tr>";
                        $i++;
                    }



                    mysqli_close($connect);
                    
                    ?>
                </table>
                <form action="szachy.php" method="POST">
                    <button type="submit" name="but1">Losuj nową parę graczy</button>
                <?php
    
                    if(isset($_POST["but1"])) {
                        $connect = mysqli_connect("localhost","root","","szachy");
                                    
                        $zapytanie = mysqli_query($connect,"SELECT pseudonim, klasa FROM zawodnicy ORDER BY RAND() LIMIT 2;");

                        echo "<h4>";
                        while ($row = mysqli_fetch_array($zapytanie)){
                        echo $row["pseudonim"] . " " . $row["klasa"] . " ";
                        }
                        echo "</h4>";

                        mysqli_close($connect);
                    }
                
                ?>
                </form>
                <p>Legenda: AM - Absolutny Mistrz, SM - Szkolny Mistrz, PM - Mistrz Poziomu, KM - Mistrz Klasowy</p>
            </div>
        </div>
    </main>
    <footer>
        <p>Stronę wykonał: Shvachko Hlib</p>
    </footer>
</body>
</html>