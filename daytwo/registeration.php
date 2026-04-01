
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
<form action="registeration.php" method="post">
    <label for="fname">First Name:</label>
    <input type="text" id="fname" name="fname"><br><br>

    <label for="lname">Last Name:</label>
    <input type="text" id="lname" name="lname"><br><br>

    <label for="address">Address:</label>
    <input type="text" id="address" name="address"><br><br>

    <label for="country">Country:</label>
    <select id="country" name="country">
        <option value="usa">USA</option>
        <option value="canada">Canada</option>
        <option value="uk">UK</option>
    </select><br><br>   

    <label>Gender:</label>
    <input type="radio" id="male" name="gender" value   ="male
">    <label for="male">Male   </label>
    <input type="radio" id="female" name="gender" value="female">  
 <label for="female">Female </label>
 <br><br>

    <label>Skills:</label>
    <input type="checkbox" id="php" name="skills[]" value="php">    <label for="php">PHP</label>
    <input type="checkbox" id="javascript" name="skills[]" value="javascript">    <label for="javascript">JavaScript</label>
    <input type="checkbox" id="python" name="skills[]" value="python">    <label for="python">Python</label><br><br>

    <label for="username">Username:</label>
    <input type="text" id="username" name="username"><br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password"><br><br>

    <label for="department">Department:</label>
    <select id="department" name="department">
        <option value="it">IT</option>
        <option value="hr">HR</option>
        <option value="finance">Finance</option>
    </select><br><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Reset">
</form>


</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $address = $_POST["address"];
    $country = $_POST["country"];
    $gender = $_POST["gender"];     

    $skills = isset($_POST["skills"]) ? $_POST["skills"] : [];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $department = $_POST["department"];
    


$file = fopen("registration_data.txt","w");
fwrite($file,"First Name: " . $fname . "\n");
fwrite($file,"Last Name: " . $lname . "\n");
fwrite($file,"Address: " . $address . "\n");
fwrite($file,"Country: " . $country . "\n");
fwrite($file,"Gender: " . $gender . "\n");
fwrite($file,"Skills: " . implode(", ", $skills) . "\n");
fwrite($file,"Username: " . $username . "\n");
fwrite($file,"Password: " . $password . "\n");
fwrite($file,"Department: " . $department . "\n");
fclose($file);


header("Location: review.php");
exit();
}
?>

