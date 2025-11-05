<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Purata Markah</title>
</head>
<body>
	<?php
	$txt1 = "Purata Markah";
	$a1 = 80;
	$b1 = 76;
	$c1 = 87;
	$d1 = 93;
	$Jumlah = $a1+$b1+$c1+$d1;
	$Purata = $Jumlah / 4;
	echo $txt1;
	echo "<br>";
	echo "BM",":",$a1;
	echo "<br>";
	echo "BI",":",$b1;
	echo "<br>";
	echo "MT",":",$c1;
	echo "<br>";
	echo "SC",":",$d1;
	echo "<br>";
	echo "Jumlah",":",$Jumlah;
	echo "<br>";
	echo "Purata",":",$Purata,"%";
	?>
</body>
</html>