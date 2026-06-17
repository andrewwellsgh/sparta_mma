<!DOCTYPE HTML>
	<html>
		<head>
			<title>Sparta MMA Academy | Official Website</title>
			<meta charset="UTF-8"/>
			<meta description =" Everyone Welcome. MMA (Mixed Martial Arts) Gym in Eastbourne. First Class is Free. | Mixed Martial Arts (MMA) | Wrestling | Boxing | Muay Thai | BJJ (Brazilian Jiu Jitsu) | Yoga | Luta Livre ">
			
			<link rel="stylesheet" type="text/css" href="normalize.css">
			<link rel="stylesheet" type="text/css" href="main5-2.css">
            <link rel="icon" href="img/favicon.ico" type="image/x-icon">

			<meta id="view" name="viewport" content="width=device-width, initial-scale=1.0"/>
           
           <?php
            if ($_GET['a'] !== 'adam') {
             //push back
               echo '<meta http-equiv="refresh"
               content="0; url=/">';
            }
           ?>

		</head>

		<body>

<?php

if ($_GET['a'] === 'adam') {
 echo '
  <img class="fullscreen_stats" src="img/stats/adam_stats.png"/>
 ';
}


?>

            <div class="button_1">
                <a href="index.php">
                    <p class="button_1_p">Back</p>
                </a>
            </div>
      
           
 </body>
</html>
