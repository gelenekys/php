
<?php
echo "1.";
echo "<br>";
for ($i = 1; $i <=100; $i++) {
    echo $i." ";
}

echo "<br>";
echo "2.";
echo "<br>";

for ($i = 1; $i <=100; $i++) {
    if ($i <= 50){
        echo $i." ";}
    else{
        echo "hodně ";}
}

echo "<br>";
echo "3.";
echo "<br>";

for ($i = 1; $i <=100; $i++) {
    if ($i % 2 == 0)
        {echo $i." ";}
}

echo "<br>";
echo "4.";
echo "<br>";

for ($i = 1; $i <=100; $i++) {
    if ($i % 3 == 0)
        {echo $i." ";}
}

echo "<br>";
echo "5.";
echo "<br>";

for ($i = 1; $i <=100; $i++) {
    if ($i % 3 == 0)
        {echo "BUM";}
    elseif ($i % 5 == 0)
        {echo "PRÁSK";}
    elseif ($i % 5 == 0 and $i % 3 == 0)
        {echo "BUM PRÁSK";}
    else echo $i;
}

echo "<br>";
echo "6.";
echo "<br>";

$pole = ["ano", "ne", "nevim","mozna","urcite","vubec","proc","kdy","kde"];

foreach ($pole as $polee) {
    echo $polee." ";
}

echo "<br>";
echo "7.";
echo "<br>";

foreach ($pole as $polee) {
    if (strlen($polee) > 5)
        {echo strtoupper($polee)." ";}
    else echo $polee." ";
}

echo "<br>";
echo "8.";
echo "<br>";

$jmeno = "Matous";
$vek = "48";
echo ("Ahoj, jsem $jmeno a je mi $vek let!");

echo "<br>";
echo "9.";
echo "<br>";

echo (rand(1,6));

echo "<br>";
echo "10.";
echo "<br>";

$podmet = ["Matous", "Sam", "Vasek", "Max", "Anicka", "Filip", "Vincent", "Bruno"];
$prisudek = ["krade", "vidí", "mlátí", "křičí na"];
$predmet = ["Vaška", "jídlo", "lampu", "televizi", "rozvrh"];

echo ($podmet[rand(0,7)]." ".$prisudek[rand(0,3)]." ".$predmet[rand(0,4)]) 

?>

