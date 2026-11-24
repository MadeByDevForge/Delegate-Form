<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: events.php");
    exit;
}

if (!isset($_SESSION["booking_token"]) ||
    !is_string($_POST["token"] ?? null) ||
    !hash_equals($_SESSION["booking_token"], $_POST["token"])) {
    exit("Invalid request. Please return to Events and try again.");
}

$event_id = filter_input(INPUT_POST, "event_id", FILTER_VALIDATE_INT);
$user_id = $_SESSION["user_id"];

if (!$event_id || $event_id < 1) {
    exit("Invalid event selected.");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require "db.php";

try {
    mysqli_begin_transaction($conn);

    // Lock this event while checking and saving the booking.
    $sql = "SELECT capacity FROM events WHERE event_id = ? FOR UPDATE";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);
    $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$event) {
        $message = "This event could not be found.";
    } else {
        // Check whether this user already has a booking.
        $sql = "SELECT booking_id FROM bookings
                WHERE user_id = ? AND event_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $event_id);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($existing) > 0) {
            $message = "You have already booked this event.";
        } else {
            // Count the places already taken.
            $sql = "SELECT COUNT(*) AS total FROM bookings
                    WHERE event_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $event_id);
            mysqli_stmt_execute($stmt);
            $count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if ($count["total"] >= $event["capacity"]) {
                $message = "Sorry, this event is full.";
            } else {
                // Reserve one place for the logged-in user.
                $sql = "INSERT INTO bookings (user_id, event_id)
                        VALUES (?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ii", $user_id, $event_id);
                mysqli_stmt_execute($stmt);

                $message = "Your booking was successful.";
            }
        }
    }

    mysqli_commit($conn);
} catch (mysqli_sql_exception $error) {
    mysqli_rollback($conn);
    error_log($error->getMessage());
    $message = "The booking could not be completed. Please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Booking result | MOMENTUM</title>
</head>

<body style="max-width: 900px; margin: 0 auto; padding: 24px; background: #fff; color: #263b33; font-family: Arial, sans-serif; line-height: 1.6;">

  <header style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; padding-bottom: 22px; border-bottom: 1px solid #dce5df;">
    <a href="index.php">
      <img src="images/momentum-logo.png" alt="Momentum" width="180" style="display: block; max-width: 100%; height: auto;">
    </a>

    <nav aria-label="Main navigation" style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px;">
      <a href="events.php" style="color: #52635a; text-decoration: none;">Events</a>
      <a href="bookings.php" style="color: #52635a; text-decoration: none;">My Bookings</a>
<form action="logout.php" method="post" style="margin: 0;">
  <input
    type="hidden"
    name="token"
    value="<?php echo $_SESSION["booking_token"]; ?>">

  <button
    type="submit"
    style="padding: 0; border: 0; background: none; color: #52635a; font: inherit; cursor: pointer;">
    Log out
  </button>
</form>
    </nav>
    </header>

  <main style="padding: 40px 0 50px;">
    <h1 style="margin: 0 0 12px; color: #163d2e; font-size: 30px; line-height: 1.2;">
      Booking result
    </h1>

    <section style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <p role="status" style="margin: 0 0 22px;">
        <?php echo htmlspecialchars($message); ?>
      </p>

      <a href="events.php" style="display: inline-block; padding: 10px 20px; border-radius: 4px; background: #90d4c5; color: #163d2e; font-size: 14px; font-weight: bold; text-decoration: none;">
        Return to Events
      </a>
    </section>
  </main>

  <footer style="padding-top: 18px; border-top: 1px solid #dce5df; color: #65736b; font-size: 12px;">
    <p>Student number: 3515350</p>
  </footer>

</body>
</html>