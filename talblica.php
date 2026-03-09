<?php

for($i = 1; $i <= 10; $i++){
    echo "<br>";
    
    for($j = 1; $j <= 10; $j++){
        $wynik = $i * $j;
        
        if($wynik % 2 == 0){
            echo "<span style='color:blue'> $wynik </span>";
        } else {
            echo "<span style='color:green'> $wynik </span>";
        }
    }
}
echo "<br>";
$liczba = $_POST['p1'];
switch($liczba){
	case 2:
	for($i = 1; $i<=10; $i++){
		$cos = $liczba + $i;
		echo " ";
		echo $cos * $cos;
	}
	break;
	case 3: 
	for($i = 1; $i<=10; $i++){
		$cos = $liczba + $i;
		echo " ";
		echo $cos * $cos * $cos;
	}
	break;
	case 4: 
for($i = 1; $i<=10; $i++){
		$cos = $liczba + $i;
		echo " ";
		echo $cos * $cos * $cos * $cos;
	}
	break;

}
?>