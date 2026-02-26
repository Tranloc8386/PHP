<?php 
$name="Nguyen Huy Hoang";
$age= 25;
$phone = "0986421127";
$email= "hoang@gmail.com";
$address ="So 7- My Dinh_HaNoi";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>btvn1</title>
</head>
<body>
    <table>
        <tr>
            <td>Name</td>
            <td><?php echo   $name;?></td>
        </tr>
        <tr>
            <td>Age</td>
            <td><?php  echo $age;?></td>
        </tr>
        <tr>
            <td>Phone</td>
            <td><?php  echo $phone;?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php  echo $email;?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php  echo $address;?></td>
        </tr>
    </table>
</body>
</html>