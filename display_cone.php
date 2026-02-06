<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cone Volume and Surface Area</title>
</head>
<body>
    <?php
        require 'cone.php';

        // place cone values
        //Cone 1
        $cone1_diameter = 10;
        $cone1_height = 20;
        //Cone 2
        $cone2_diameter = 30;
        $cone2_height = 40;
        //Cone 3
        $cone3_diameter = 50;
        $cone3_height = 60;

        //create cone object
        //Cone 1
        $cone1 = new Cone($cone1_diameter, $cone1_height);
        $cone1_volume = $cone1->getVolume();
        $cone1_area = $cone1->getArea();
        //Cone 2
        $cone2 = new Cone($cone2_diameter, $cone2_height);
        $cone2_volume = $cone2->getVolume();
        $cone2_area = $cone2->getArea();
        //Cone 3
        $cone3 = new Cone($cone3_diameter, $cone3_height);
        $cone3_volume = $cone3->getVolume();
        $cone3_area = $cone3->getArea();

        //display Cone information
        //Cone 1
        echo "Cone with $cone1_diameter diameter and $cone1_height height: </br>";
        echo "Volume = $cone1_volume </br>";
        echo "Surface Area = $cone1_area </br>";
        //Cone 2
        echo "</br>Cone with $cone2_diameter diameter and $cone2_height height: </br>";
        echo "Volume = $cone2_volume </br>";
        echo "Surface Area = $cone2_area </br>";
        //Cone 3
        echo "</br>Cone with $cone3_diameter diameter and $cone3_height height: </br>";
        echo "Volume = $cone3_volume </br>";
        echo "Surface Area = $cone3_area"
    ?>
</body>
</html>