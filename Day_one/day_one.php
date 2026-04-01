<?php 
echo "welcome to php , <br>";

$x=5;
$y= "welcome";
$z= "true";
var_dump($x, $y , $z);
echo "<br>";
for ($i= 0; $i< 15; $i++) {
    echo "the number is: $i <br>";
}
do {
    echo "the number is: $i <br>";
    $i++;
} while ($i < 15);
echo "";

define("name", "ITI");
echo "the value of name  is: " . name;

echo "<br>";
echo "the type of x is: " . gettype($x), "<br>",
 "the type of y is: " . gettype($y), 
 "<br>", "the type of z is: " . gettype($z);
echo "<br>";
echo isset($x) ? "x is set" : "x is not set";
echo "<br>";
echo isset($y) ? "y is set" : "y is not set";
echo "<br>";
echo isset($z) ? " z is set ":" z is not set ";

$m=20;
$n=10;
$result = ($m-$n)   ;
if ($result >50) {
    echo "Accept";
} else {
    echo " <br> Reject";
}

echo
"html><head>
    <title>Table Example</title>
</head>
<body>
    <table border='1'>
        <tr>
            <th>Name</th>
            <th>Salary</th>
        </tr>
        <tr>        
            <td>" . "John Doe" . "</td>
            <td>" . "5000" . "</td> 

        </tr>
    </table>
</body>         
</html>";               
echo "";
function numberToString($number) {
    return strval($number);
}
echo numberToString(123); // returns '123';
echo "<br>";
echo numberToString(999); // returns '999';
echo "<br>";


?>