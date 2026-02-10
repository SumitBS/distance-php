<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action ="" method="get">
    enter values : <br>
    <input type="number" name="value"><br>
    <input type="radio" name="choise" value="f2" required>Feet to Inches<br>
    <input type="radio" name="choise" value="2f" required>Inches to Feet<br>
    <input type ="submit" value="submit"><br>
    </form>
</body>
</html>
<?php
class distance
{
    public $feet;
    public $inches;

     function convert_f_to_i($feet)
    {
        return $feet*12;
    }
     function convert_i_to_f($inches)
    {
        return $inches/12;
    }   
}

$value=$_GET['value'];
$choise=$_GET['choise'];
$d= new distance();
if($choise=="f2")
    {
        echo"feet :{$value}<br>";
        echo"inches :{$d->convert_f_to_i($value)}<br>";
    }
    elseif($choise=="2f")
    {
        echo"inches :{$value}<br>";
        echo"feet :{$d->convert_i_to_f($value)}<br>";
    }
?>