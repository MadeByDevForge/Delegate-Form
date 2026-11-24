<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}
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
    <a href="index.html">
      <img src="images/momentum-logo.png" alt="Momentum" width="180" style="display: block; max-width: 100%; height: auto;">
    </a>
    <nav aria-label="Main navigation" style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px;">
      <a href="index.html" style="color: #52635a; text-decoration: none;">Login</a>
      <a href="events.html" aria-current="page" style="color: #163d2e; font-weight: bold; text-decoration: none; border-bottom: 3px solid #90d4c5;">Events</a>
      <a href="bookings.html" style="color: #52635a; text-decoration: none;">My Bookings</a>
    </nav>
  </header>

  <main style="padding: 40px 0 50px;">
    <h1 style="margin: 0 0 12px; color: #163d2e; font-size: 30px; line-height: 1.2;">Available events</h1>
    <p>View the events and choose the sessions you would like to attend.</p>



    <section aria-labelledby="event-1" style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <h2 id="event-1" style="margin: 0 0 12px; color: #163d2e; font-size: 21px; line-height: 1.3;">The Future of Connectivity</h2>
      <p>A talk about next-generation telecommunications networks.</p>
      <p>Places left: 18 of 30</p>
      <form aria-describedby="preview-note">
        <input type="hidden" name="event_id" value="1">
        <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold; opacity: 1;" disabled>Book event</button>
      </form>
    </section>

    <section aria-labelledby="event-2" style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <h2 id="event-2" style="margin: 0 0 12px; color: #163d2e; font-size: 21px; line-height: 1.3;">Customer Connections</h2>
      <p>A discussion about improving customer experiences and building trust.</p>
      <p>Places left: 8 of 20</p>
      <form aria-describedby="preview-note">
        <input type="hidden" name="event_id" value="2">
        <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold; opacity: 1;" disabled>Book event</button>
      </form>
    </section>

    <section aria-labelledby="event-3" style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <h2 id="event-3" style="margin: 0 0 12px; color: #163d2e; font-size: 21px; line-height: 1.3;">Innovation in Action</h2>
      <p>A workshop exploring AI and connected technologies.</p>
      <p>Places left: 6 of 15</p>
      <form aria-describedby="preview-note">
        <input type="hidden" name="event_id" value="3">
        <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold; opacity: 1;" disabled>Book event</button>
      </form>
    </section>

    <section aria-labelledby="event-4" style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <h2 id="event-4" style="margin: 0 0 12px; color: #163d2e; font-size: 21px; line-height: 1.3;">Building Resilient Networks</h2>
      <p>A panel discussion about network reliability and security.</p>
      <p>Places left: 14 of 25</p>
      <form aria-describedby="preview-note">
        <input type="hidden" name="event_id" value="4">
        <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold; opacity: 1;" disabled>Book event</button>
      </form>
    </section>

    <section aria-labelledby="event-5" style="margin: 22px 0; padding: 24px; background: #f0f6f3; border: 1px solid #dce5df; border-left: 3px solid #90d4c5; border-radius: 6px;">
      <h2 id="event-5" style="margin: 0 0 12px; color: #163d2e; font-size: 21px; line-height: 1.3;">Networking Reception</h2>
      <p>An opportunity to meet other delegates and share ideas.</p>
      <p>Places left: 22 of 40</p>
      <form aria-describedby="preview-note">
        <input type="hidden" name="event_id" value="5">
        <button type="button" style="padding: 10px 20px; border: 0; border-radius: 4px; background: #90d4c5; color: #163d2e; font: inherit; font-size: 14px; font-weight: bold; opacity: 1;" disabled>Book event</button>
      </form>
    </section>

  </main>

  <footer style="padding-top: 18px; border-top: 1px solid #dce5df; color: #65736b; font-size: 12px;">
    <p>Student number: 3515350</p>
  </footer>
</body>
</html>
