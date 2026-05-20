<?php
require_once "UserController.php";
$controller = new UserController();
session_start();

// Inicializar variables
$nameErr = $emailErr = $genderErr = $userErr = "";
$name = $email = $gender = $user = "";

// Validación del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if (empty($_POST["name"])) {
    $nameErr = "Name is required";
  } else {
    $name = test_input($_POST["name"]);
    if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
      $nameErr = "Only letters and white space allowed";
    }
  }

  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }

  if (empty($_POST["user"])) {
    $userErr = "Password is required";
  } else {
    $user = test_input($_POST["user"]);
  }

  if (empty($_POST["gender"])) {
    $genderErr = "Gender is required";
  } else {
    $gender = test_input($_POST["gender"]);
  }

  if (empty($nameErr) && empty($emailErr) && empty($userErr) && empty($genderErr)) {

    $resultado = $controller->login($email, $user);

    if ($resultado === "OK") {

        if ($_SESSION["rol"] === "admin") {
            header("Location: perfil_admin.php");
        } else {
            header("Location: perfil_usuario.php");
        }
        exit();

    } else {
        $emailErr = $resultado;
    }
  }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

<!DOCTYPE HTML>
<html>
<head>
<style>
.error {color: #FF0000;}
</style>
</head>
<body>

<h2>LOGIN WEB</h2>
<p><span class="error">* required field</span></p>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

  Name: <input type="text" name="name" value="<?php echo $name;?>">
  <span class="error">* <?php echo $nameErr;?></span>
  <br><br>

  E-mail: <input type="text" name="email" value="<?php echo $email;?>">
  <span class="error">* <?php echo $emailErr;?></span>
  <br><br>

  Password:
  <input type="password" name="user">
  <span class="error">* <?php echo $userErr;?></span>
  <br><br>

  Gender:
  <input type="radio" name="gender" <?php if ($gender=="female") echo "checked";?> value="female">Female
  <input type="radio" name="gender" <?php if ($gender=="male") echo "checked";?> value="male">Male
  <input type="radio" name="gender" <?php if ($gender=="other") echo "checked";?> value="other">Other
  <span class="error">* <?php echo $genderErr;?></span>
  <br><br>

  <input type="submit" name="submit" value="Submit">
</form>

</body>
</html>
