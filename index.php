<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT user_id, password_hash FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["user_id"];

        header("Location: events.php");
        exit;
    } else {
        $error = "Username or password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | MOMENTUM</title>
</head>
<body style="max-width: 900px; margin: 0 auto; padding: 24px; background: #fff; color: #263b33; font-family: Arial, sans-serif; line-height: 1.6;">
  <header style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; padding-bottom: 22px; border-bottom: 1px solid #dce5df;">
    <a href="index.php">
      <img src="images/momentum-logo.png" alt="Momentum" width="180" style="display: block; max-width: 100%; height: auto;">
    </a>
    <nav aria-label="Main navigation" style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px;">
      <a href="index.php" aria-current="page" style="color: #263b33; font-weight: bold; text-decoration: none; border-bottom: 3px solid #90d4c5;">Login</a>
      <a href="events.php" style="color: #52635a; text-decoration: none;">Events</a>
      <a href="bookings.php" style="color: #52635a; text-decoration: none;">My Bookings</a>
    </nav>
  </header>

  <main style="padding: 40px 0 50px;">
    <h1 style="margin: 0 0 12px; color: #163d2e; font-size: 30px; line-height: 1.2;">Delegate login</h1>
    <p style="margin: 0 0 26px; color: #5d6b62;">Log in to view events and manage your bookings.</p>

  <?php if ($error != "") { ?>
    <p style="color: #a12222;" role="alert">
        <?php echo $error; ?>
    </p>
<?php } ?>

    <form action="index.php" method="post" style="max-width: 380px; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-top: 3px solid #90d4c5; border-radius: 6px;">
      <p>
        <label for="username" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold;">Username</label>
        <input
          id="username"
          name="username"
          type="text"
          autocomplete="username"
          style="box-sizing: border-box; width: 100%; padding: 11px; border: 1px solid #a6b6ac; border-radius: 4px; background: #fff; font: inherit;"
          required>
      </p>

      <p>
        <label for="password" style="display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold;">Password</label>
        <input
          id="password"
          name="password"
          type="password"
          autocomplete="current-password"
          style="box-sizing: border-box; width: 100%; padding: 11px; border: 1px solid #a6b6ac; border-radius: 4px; background: #fff; font: inherit;"
          required>
      </p>

      <button type="submit" style="width: 100%; padding: 11px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-weight: bold;">Log in</button>
    </form>

  </main>

  <footer style="padding-top: 18px; border-top: 1px solid #dce5df; color: #65736b; font-size: 12px;">
    <p>Student number: 3515350</p>
  </footer>
</body>
</html>