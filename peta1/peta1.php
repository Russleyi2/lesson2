<?php
$length = $width = $area = 0;
?>
<!doctype html>
<html>
    <head>
        <title>PHP Example 2.4</title>
    </head>
    <body>
        <form method="POST" action=""> 
            <h2>PHP Example 2.4</h2>
<?php
if (isset ($_POST ['compute'])) {
    $length=$_POST ['length'];
    $width=$_POST ['width'];
    $area=$length*$width;
}
?>
                <p>Lenght: <input type = "text"
name = "length" value = "<?=$length;?>"/></p>
                <p>width: <input type = "text" name = "width"
value = "<?= $width; ?>" /></p>
                <input type ="submit" name="compute"
value = "Compute"/>
                <p>area: <input type = "text" name = "area" 
value = "<?=$area;?>"/></p>
        </form>             
    </body>
</html>