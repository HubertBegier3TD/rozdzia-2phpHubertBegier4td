<?php
$a = 7;
if ($a%2 > 0)
{
  echo "Liczba nieparzysta";
}
if ($a%2 == 0)
{
  echo "Liczba parzysta";
}
//sprawdzanie if-em czy liczba jest parzysta
$a = 6; 
echo "<br>";
if ($a%2 > 0) 
{
  echo "Liczba nieparzysta";
}
else {
  echo "Liczba parzysta";
}
//to samo ale z else
$a = 34;

if ($a%8 == 0) 
  echo "Liczba podzielna przez osiem";

elseif ($a%4 == 0) 
  echo "Liczba podzielna przez 4, ale nie przez 8";

elseif ($a%2 == 0) 
  echo "Liczba podzielna przez 2, ale nie przez 4";

else 
  echo "Liczba nieparzysta";
//jezeli wczesniejsze nie dziala, to idzie po kolei po else-if-ach, az ktorys nie zadziala. jezeli jakis zadziala, to go przyjmuje
$a = 72;

switch ($a){
case 1:
  echo "Wartość zmiennej a to 1";
  break;

case 2:
  echo "Wartość zmiennej a to 2";
  break;

case 3:
  echo "Wartość zmiennej a to 3";
  break;

case 72:
  echo "Wartość zmiennej a to 72";
  break;

default:
  echo "Żadna z powyższych";
  break;
}
//switch jest dosc podobny do else if
//while robi cos dopoki dany warunek jest spelniony
$zmienna=2;
while($zmienna < 101){
  echo $zmienna;
  echo "<br>";
  $zmienna++;
} 
//while sprawdza warunek na starcie, a do while na koncu
$zmienna = 200;
do 
{
  echo $zmienna;
  $zmienna++;
} 
while($zmienna < 101);
//petla for robi cos dana ilosc razy
$z = 1;
echo "<br>";
for($i=0; $i < 100; $i++)
{
$z+=$i;
$z+=$i;
echo "<br>";
echo $z;
}
// ? pozwala skrocic zapis if
$a = 5; 
$odpowiedz = ($a>5) ? 'Większa od 5' : 'Mniejsza, bądź równa 5';
echo "<br>";
echo $odpowiedz;
?>