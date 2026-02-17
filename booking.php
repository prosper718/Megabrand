<?php
session_start();
require_once 'db/config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// Fetch available billboards with IDs and locations

$billboards = [];
$result = $conn->query("SELECT id, location, price FROM billboards WHERE is_available = 1 ORDER BY location ASC");
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $billboards[] = $row;
  }
}

// Pre-select billboard if passed in URL
$selected_id = isset($_GET['billboard_id']) ? intval($_GET['billboard_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book a Billboard - Mega Brand</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f5f5f5;
    }
    header, footer {
      background: #0b1d3a;
      color: white;
      padding: 1rem 2rem;
      text-align: center;
    }
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
    }
    .nav-links {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }
    .nav-links a, .btn {
      color: white;
      text-decoration: none;
      font-weight: 600;
    }
    .btn {
      background: #ffae00;
      padding: 0.5rem 1rem;
      border-radius: 5px;
    }
    .form-section {
      max-width: 600px;
      margin: 3rem auto;
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    .form-section h2 {
      color: #0b1d3a;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .form-group {
      margin-bottom: 1rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #333;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }
    .form-group textarea {
      resize: vertical;
    }
    .form-section button {
      width: 100%;
      padding: 1rem;
      background: #0b1d3a;
      color: white;
      font-size: 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .form-section button:hover {
      background: #09294c;
    }
  </style>
</head>
<body>

  <header>
    <div class="navbar">
      <div class="logo">MEGA BRAND</div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#services">Services</a></li>
      </ul>
      <a href="php/logout.php" class="btn">Logout</a>
    </div>
  </header>

  <section class="form-section">
    <h2>Book a Billboard</h2>
    <?php if (isset($_SESSION['booking_error'])): ?>
      <div style="padding: 1rem; margin-bottom: 1rem; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px;">
        <?php 
          echo htmlspecialchars($_SESSION['booking_error']); 
          unset($_SESSION['booking_error']);
        ?>
      </div>
    <?php endif; ?>
    <form action="php/process_booking.php" method="post">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required>
      </div>

      <!-- Billboard location section -->
      <div class="form-group">
        <label for="billboard_location">Billboard Location</label>
        <?php if (isset($_GET['location'])): ?>
          <input type="hidden" name="billboard_location" value="<?php echo htmlspecialchars(urldecode($_GET['location'])); ?>">
          <input type="text" value="<?php echo htmlspecialchars(urldecode($_GET['location'])); ?>" readonly>
          <?php 
            $selected_price = '';
            foreach ($billboards as $bb) {
              if ($bb['location'] === urldecode($_GET['location'])) {
                $selected_price = $bb['price'];
                break;
              }
            }
          ?>
        <?php elseif ($selected_id): ?>
          <input type="hidden" name="billboard_id" value="<?php echo $selected_id; ?>">
          <?php 
            $selected_price = '';
            foreach ($billboards as $bb) {
              if ($bb['id'] === $selected_id) {
                $selected_price = $bb['price'];
                break;
              }
            }
          ?>
          <input type="text" value="<?php 
              foreach ($billboards as $bb) {
                if ($bb['id'] === $selected_id) {
                  echo htmlspecialchars($bb['location']);
                  break;
                }
              }
            ?>" readonly>

        <?php else: ?>
          <select id="billboard_id" name="billboard_id" required>
            <option value="">-- Select Billboard Location --</option>
            <?php foreach ($billboards as $bb): ?>
              <option value="<?php echo (int)$bb['id']; ?>" data-price="<?php echo htmlspecialchars($bb['price']); ?>">
                <?php echo htmlspecialchars($bb['location']); ?>
              </option>
            <?php endforeach; ?>
          </select>

        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="date">Start Date</label>
        <input type="date" id="date" name="date" required>
      </div>
      <div class="form-group">
        <label for="duration">Duration (months)</label>
        <input type="number" id="duration" name="duration" min="1" max="6" value="1" required>
      </div>
      
   
      <div class="form-group">
  <label for="notes">Message <span style="color:#c00">(required, max 100 chars)</span></label>
  <textarea id="notes" name="notes" rows="4" maxlength="100" required placeholder="Add any special requests or details (max 100 characters)"></textarea>
      </div>
      <button type="submit">Submit Booking</button>
      <div id="notes-error" style="color:#c00;display:none;margin-top:10px;font-size:14px;"></div>
    </form>
    <script>

      // Real-time total price calculation
      function getSelectedPrice() {
        // Dropdown selection
        var select = document.getElementById('billboard_id');
        if (select && select.options.length > 0) {
          var selected = select.options[select.selectedIndex];
          var price = selected.getAttribute('data-price');
          if (price) return parseFloat(price);
        }
        // Pre-selected billboard (from URL)
        if (window.selected_price) {
          return parseFloat(window.selected_price);
        }
        // Try to get price from readonly input (if set)
        var priceInput = document.querySelector('input[readonly]');
        if (priceInput && priceInput.value && !isNaN(parseFloat(priceInput.value.replace(/[^\d.]/g, '')))) {
          return parseFloat(priceInput.value.replace(/[^\d.]/g, ''));
        }
        return 0;
      }

      function updateTotalPrice() {
        var price = getSelectedPrice();
        var durationInput = document.getElementById('duration');
        var duration = parseInt(durationInput.value) || 1;
        var total = price * duration;
        // Total price field is removed, so this line is no longer needed
      }

      document.getElementById('duration').addEventListener('input', updateTotalPrice);
      document.getElementById('duration').addEventListener('change', updateTotalPrice);
      var billboardSelect = document.getElementById('billboard_id');
      if (billboardSelect) {
        billboardSelect.addEventListener('change', updateTotalPrice);
      }
      // Initial update after DOM is ready
        // Total price update is removed as the field is no longer present

      document.querySelector('form').addEventListener('submit', function(e) {
        var notes = document.getElementById('notes').value.trim();
        var errorDiv = document.getElementById('notes-error');
        // Basic inappropriate/nonsense filter: block random strings or banned words
        var bannedPatterns = [
          /wpriguuuiruuguwfuhwiifjijoffjowjofojwihfihifh/i,
          /[a-z]{10,}/i, // blocks long random strings
          /fuck|shit|bitch|idiot|stupid|dumb|nonsense|spam|xxx|porn|sex|badword/i // add more as needed
        ];
        if (!notes) {
          errorDiv.textContent = "Message is required.";
          errorDiv.style.display = 'block';
          e.preventDefault();
          return false;
        }
        if (notes.length > 100) {
          errorDiv.textContent = "Message must be 100 characters or less.";
          errorDiv.style.display = 'block';
          e.preventDefault();
          return false;
        }
        for (var i = 0; i < bannedPatterns.length; i++) {
          if (bannedPatterns[i].test(notes)) {
            errorDiv.textContent = "Message contains inappropriate or nonsense content.";
            errorDiv.style.display = 'block';
            e.preventDefault();
            return false;
          }
        }
        errorDiv.style.display = 'none';
      });
    </script>

    <?php
    if (isset($_GET['location'])) {
        $location = urldecode($_GET['location']);
        echo "<p>Selected Billboard Location: <strong>$location</strong></p>";
    }
    ?>
  </section>

  <footer>
    <p>&copy; 2025 Mega Brand. All rights reserved.</p>
  </footer>

</body>
</html>
<?php $conn->close(); ?>
