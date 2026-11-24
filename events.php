<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

require "db.php";

$sql = "SELECT event_id, event_name, description, capacity FROM events";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Events | MOMENTUM</title>
</head>
<body style="max-width: 900px; margin: 0 auto; padding: 24px; background: #fff; color: #263b33; font-family: Arial, sans-serif; line-height: 1.6;">
  <header style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; padding-bottom: 22px; border-bottom: 1px solid #dce5df;">
    <a href="index.php">
      <img src="images/momentum-logo.png" alt="Momentum" width="180" style="display: block; max-width: 100%; height: auto;">
    </a>
    <nav aria-label="Main navigation" style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px;">
      <a href="index.php" style="color: #52635a; text-decoration: none;">Login</a>
      <a href="events.php" aria-current="page" style="color: #163d2e; font-weight: bold; text-decoration: none; border-bottom: 3px solid #90d4c5;">Events</a>
      <a href="bookings.php" style="color: #52635a; text-decoration: none;">My Bookings</a>
    </nav>
  </header>

  <main style="padding: 40px 0 50px;">
    <h1 style="margin: 0 0 12px; color: #163d2e; font-size: 30px; line-height: 1.2;">Available events</h1>
    <p>View the events and choose the sessions you would like to attend.</p>



    <?php while ($event = mysqli_fetch_assoc($result)) { ?>

  <section style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
    <h2 style="margin: 0 0 12px; color: #163d2e; font-size: 21px;">
      <?php echo htmlspecialchars($event["event_name"]); ?>
    </h2>

    <p><?php echo htmlspecialchars($event["description"]); ?></p>

    <p>Capacity: <?php echo $event["capacity"]; ?></p>

    <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold;" disabled>
      Book event
    </button>
  </section>

<?php } ?>

  </main>

  <footer style="padding-top: 18px; border-top: 1px solid #dce5df; color: #65736b; font-size: 12px;">
    <p>Student number: 3515350</p>
  </footer>
</body>
</html>
