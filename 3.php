<?php
$name = "Nguyen Huy Hoang";
$age = 25;
$phone = "0332887446";
$email = "luong@gmail.com";
$address = "So 7 - Ha Noi";
$gender = 1;
$avatar = "https://mega.com.vn/media/news/0106_Hinh-nen-ronadol-4k6.jpg";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Btvn 3</title>
</head>

<body>
    <form>
        <table>
            <tr>
                <td>Name</td>
                <td>
                    <input type="text" value="<?php echo $name; ?>">
                </td>
            </tr>
            <tr>
                <td>Age</td>
                <td>
                    <input type="text" value="<?php echo $age; ?>">
                </td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>
                    <input type="text" value="<?php echo $phone; ?>">
                </td>
            </tr>
            <tr>
                <td>Email</td>
                <td>
                    <input type="text" value="<?php echo $email; ?>">
                </td>
            </tr>

            <tr>
                <td>Address</td>
                <td>
                    <input type="text" value="<?php echo $address; ?>">
                </td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                    <input type="radio" name="gender" value="1"
                        <?php if ($gender == 1) echo "checked"; ?>> Nam

                    <input type="radio" name="gender" value="0"
                        <?php if ($gender == 0) echo "checked"; ?>> Nu
                </td>
            </tr>
            <tr>
                <td>Avatar</td>
                <td>
                    <img src="<?php echo $avatar; ?>" width="100"><br><br>
                    <input type="file">
                </td>
            </tr>
            <tr>
                <td>
                    <button type="submit">UPDATE</button>
                </td>

            </tr>
        </table>
    </form>
</body>

</html>