<?php
    $usl8=["Procjena rizika","Sigurnosna analiza","Edukacija zaposlenika"];
    echo $usl8[0];
    echo count($usl8);
    $usl8[]="Testiranje lozinki";
    $usl8[1]="Analiza mreže";

    echo "<pre>";
    print_r($usl8);
    echo "<pre>";
    ?>
    <?php
    $days=["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
    echo $days[0] . ", " . $days[6];
    echo count($days);
    echo "<br>";
    for ($i=0;$i<count($days);$i++) {
        echo "The day is: " . $days[$i] . "<br>";
    }
    ?>
    <?php
    foreach($usl8 as $usla8){
        echo "<li>$usla8</li>";
    }
    foreach($usl8 as $indeks => $usla8){
        echo ($indeks+1) . "$usla8<br>";
    }
    
    ?>