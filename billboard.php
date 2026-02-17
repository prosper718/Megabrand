<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Billboards - Mega Brand</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: #f8f9fa;
      color: #222;
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
    }
    .navbar {
      background: #0b1d3a;
      color: #fff;  
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar .logo {
      font-weight: bold;
      font-size: 1.3rem;
      letter-spacing: 2px;
    }
    .nav-links {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }
    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }
    .nav-links a:hover {
      color: #ffae00;
    }
    .section {
      padding: 3rem 2rem 2rem 2rem;
      text-align: center;
    }
    .admin-controls {
      margin-bottom: 2rem;
      padding: 1rem;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }
    .admin-controls h3 {
      margin-bottom: 1rem;
      color: #0b1d3a;
    }
    .admin-panel {
      display: none;
      padding: 1rem;
      background: #f1f8ff;
      border-radius: 8px;
      margin-top: 1rem;
    }
    .toggle-admin {
      background: #ffae00;
      color: #0b1d3a;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
      margin-bottom: 1rem;
    }
    .availability-toggle {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 0.4rem 0.8rem;
      border-radius: 4px;
      font-size: 0.9rem;
      cursor: pointer;
      margin-top: 0.5rem;
    }
    .availability-toggle.unavailable {
      background: #f44336;
    }
    .status-badge {
      display: inline-block;
      padding: 0.3rem 0.6rem;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 600;
      margin-left: 0.5rem;
    }
    .status-available {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .status-unavailable {
      background: #ffebee;
      color: #c62828;
    }
    /* Removed price-tag styling */
    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
    }
    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.10);
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
    }
    .card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 8px 32px rgba(0,0,0,0.18);
      z-index: 2;
    }
    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px 10px 0 0;
      transition: transform 0.4s, box-shadow 0.3s;
      cursor: pointer;
    }
    .card img:hover {
      transform: scale(1.08) rotate(2deg);
      box-shadow: 0 8px 32px rgba(255,174,0,0.18);
    }
    .card-body {
      padding: 1.2rem 1rem 1rem 1rem;
      text-align: left;
    }
    .card-body h3 {
      margin: 0 0 0.5rem 0;
      color: #0b1d3a;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
    }
    .card-body p {
      color: #444;
      font-size: 0.98rem;
      margin: 0;
    }
    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem;
      border-top: 1px solid #eee;
      background: #f6f6f6;
    }
    .btn {
      padding: 0.5rem 1.2rem;
      background: #ffae00;
      color: #0b1d3a;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s, transform 0.2s;
      box-shadow: 0 2px 8px rgba(255,174,0,0.08);
      cursor: pointer;
    }
    .btn:hover {
      background: #e79b00;
      transform: scale(1.08);
      box-shadow: 0 8px 24px rgba(255,174,0,0.18);
    }
    .btn:disabled {
      background: #ccc;
      color: #666;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }
    footer {
      background: #0b1d3a;
      color: #fff;
      padding: 2rem;
      text-align: center;
      margin-top: 3rem;
    }
    .social-media a img {
      width: 24px;
      margin: 0 0.5rem;
    }
    @media (max-width: 600px) {
      .cards-container { grid-template-columns: 1fr; }
      .navbar { flex-direction: column; gap: 1rem; }
      .card-footer { flex-direction: column; gap: 0.5rem; }
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="logo">MEGA BRAND</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php#about">About</a></li>
      <li><a href="index.php#services">Services</a></li>
    </ul>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="php/logout.php" class="btn">Logout</a>
    <?php else: ?>
      <a href="login.html" class="btn">Login</a>
    <?php endif; ?>
  </nav>
  <section class="section">
    <h2>All <span style="color:#ffae00;">Billboards</span></h2>
    
    
    <div class="cards-container">
      <!-- Billboard 1 -->
      <div class="card" data-id="1">
        <img src="images/Picture1.png" alt="Billboard 1" class="zoomable">
        <div class="card-body">
          <h3>Billboard 1 <span class="status-badge status-available">Available</span></h3>
          <p>Great for city center campaigns.</p>
          <p>ABUJA – ALONG BALLA MOHAMMED ROAD FTT NNPC GUZAPE</p>
          <p>BOARD SIZE: 25FT X 15FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦150,000/month</div>
          <a href="booking.php?location=ABUJA%20%E2%80%93%20ALONG%20BALLA%20MOHAMMED%20ROAD%20FTT%20NNPC%20GUZAPE" class="btn btn-primary">Book Now</a>
        </div>
      </div>
      
      <!-- Billboard 2 -->
      <div class="card" data-id="2">
        <img src="images/Picture2.png" alt="Billboard 2" class="zoomable">
        <div class="card-body">
          <h3>Billboard 2 <span class="status-badge status-available">Available</span></h3>
          <p>Highway exposure for commuters.</p>
          <p>ABUJA – ALONG MURTALA MOHAMMED WAY BY MPAPE JUNCTION </p>
          <p>BOARD SIZE: 32FT X 20FT </p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦180,000/month</div>
          <a href="booking.php?location=ABUJA%20%E2%80%93%20ALONG%20MURTALA%20MOHAMMED%20WAY%20BY%20MPAPE%20JUNCTION" class="btn">Book Now</a>
        </div>
      </div>
      
      <!-- Billboard 3 -->
      <div class="card" data-id="3">
        <img src="images/Picture3.png" alt="Billboard 3" class="zoomable">
        <div class="card-body">
          <h3>Billboard 3 <span class="status-badge status-available">Available</span></h3>
          <p>Perfect for event promotions.</p>
          <p> ABUJA – LADI KWALI BY CONSTANTINE STREET FTT SHERATON HOTEL.</p>
          <p>BOARD SIZE: 25FT X 15FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦140,000/month</div>
          <a href="booking.php?location=ABUJA%20%E2%80%93%20LADI%20KWALI%20BY%20CONSTANTINE%20STREET%20FTT%20SHERATON%20HOTEL" class="btn">Book Now</a>
        </div>
      </div>
      
      <!-- Remaining billboards with the same pattern -->
      <div class="card" data-id="4">
        <img src="images/Picture4.png" alt="Billboard 4" class="zoomable">
        <div class="card-body">
          <h3>Billboard 4 <span class="status-badge status-available">Available</span></h3>
          <p>Located in a busy commercial area.</p>
          <p> ABUJA – OLUSEGUN OBASANJO WAY BY BOLINGO HOTEL FTT DEFENCE HEAD </p>
          <p>BOARD SIZE: 25FT X 15FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦160,000/month</div>
          <a href="booking.php?location=ABUJA%20%E2%80%93%20OLUSEGUN%20OBASANJO%20WAY%20BY%20BOLINGO%20HOTEL%20FTT%20DEFENCE%20HEAD" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="5">
        <img src="images/Picture5.png" alt="Billboard 5" class="zoomable">
        <div class="card-body">
          <h3>Billboard 5 <span class="status-badge status-available">Available</span></h3>
          <p>Ideal for product launches.</p>
          <p>ABUJA: ALONG OLADIPODIYA WAY BY DURUMI RECREATION GARDEN FTT PRINCE AND PRINCE JUNCTION</p>
          <p>BOARD SIZE: 118FT X 16FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦250,000/month</div>
          <a href="booking.php?location=ABUJA%3A%20ALONG%20OLADIPODIYA%20WAY%20BY%20DURUMI%20RECREATION%20GARDEN%20FTT%20PRINCE%20AND%20PRINCE%20JUNCTION" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="6">
        <img src="images/Picture6.png" alt="Billboard 6" class="zoomable">
        <div class="card-body">
          <h3>Billboard 6 <span class="status-badge status-available">Available</span></h3>
          <p>Great for seasonal campaigns.</p>
          <p>ABUJA - TAFAWA BALEWA WAY FTF UTC BY NEW CBN JUNCTION</p>
          <p>BOARD SIZE: 60FT X 20FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦220,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20TAFAWA%20BALEWA%20WAY%20FTF%20UTC%20BY%20NEW%20CBN%20JUNCTION" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="7">
        <img src="images/Picture7.png" alt="Billboard 7" class="zoomable">
        <div class="card-body">
          <h3>Billboard 7 <span class="status-badge status-available">Available</span></h3>
          <p>Visible from major intersections.</p>
          <p>ABUJA - NNAMDI AZIKIWE WAY BY TRAIN LINE FTT BERGER ROUNDABOUT</p>
          <p>BOARD SIZE: 100FT X 40FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦350,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20NNAMDI%20AZIKIWE%20WAY%20BY%20TRAIN%20LINE%20FTT%20BERGER%20ROUNDABOUT" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="8">
        <img src="images/Picture8.png" alt="Billboard 8" class="zoomable">
        <div class="card-body">
          <h3>Billboard 8 <span class="status-badge status-available">Available</span></h3>
          <p>Perfect for brand awareness.</p>
          <p>ABUJA - GWAGWALADA-LOKOJA EXP WAY BY UNIABUJA STAFF QUARTERS FTF ABUJA TO LOKOJA</p>
          <p>BOARD SIZE: 101FT X 33FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦320,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20GWAGWALADA-LOKOJA%20EXP%20WAY%20BY%20UNIABUJA%20STAFF%20QUARTERS%20FTF%20ABUJA%20TO%20LOKOJA" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="9">
        <img src="images/Picture9.png" alt="Billboard 9" class="zoomable">
        <div class="card-body">
          <h3>Billboard 9 <span class="status-badge status-available">Available</span></h3>
          <p>Located near shopping centers.</p>
          <p>ABUJA - MURTALA MOHAMMED WAY FTT DEI DEI AND KUBWA BY DUTSE JUNCTION</p>
          <p>BOARD SIZE:190.5FT X 56.2FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦450,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20MURTALA%20MOHAMMED%20WAY%20FTT%20DEI%20DEI%20AND%20KUBWA%20BY%20DUTSE%20JUNCTION" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="10">
        <img src="images/Picture10.png" alt="Billboard 10" class="zoomable">
        <div class="card-body">
          <h3>Billboard 10 <span class="status-badge status-available">Available</span></h3>
          <p>High-traffic roadside location.</p>
          <p>ABUJA - ALONG FUNMILAYO RANSON KUTI ROAD OPPOSITE SHAFA FILLING STATION FTT GARKI MARKET</p>
          <p>BOARD SIZE:40FT X 17FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦120,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20ALONG%20FUNMILAYO%20RANSON%20KUTI%20ROAD%20OPPOSITE%20SHAFA%20FILLING%20STATION%20FTT%20GARKI%20MARKET" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="11">
        <img src="images/Picture11.png" alt="Billboard 11" class="zoomable">
        <div class="card-body">
          <h3>Billboard 11 <span class="status-badge status-available">Available</span></h3>
          <p>Great for local businesses.</p>
          <p>ABUJA - ALONG BILLCLTON DRIVE BEFORE CORRECTIONAL CENTER HQ FTF AIRPORT</p>
          <p>BOARD SIZE: 70FT X 23FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦200,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20ALONG%20BILLCLTON%20DRIVE%20BEFORE%20CORRECTIONAL%20CENTER%20HQ%20FTF%20AIRPORT" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="12">
        <img src="images/Picture12.png" alt="Billboard 12" class="zoomable">
        <div class="card-body">
          <h3>Billboard 12 <span class="status-badge status-available">Available</span></h3>
          <p>Visible from public transport routes.</p>
          <p>ABUJA - AIRPORT ROAD FTT AIRPORT CLOSE TO CHIKA JUNCTION</p>
          <p>BOARD SIZE: 100FT X 40FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦340,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20AIRPORT%20ROAD%20FTT%20AIRPORT%20CLOSE%20TO%20CHIKA%20JUNCTION" class="btn">Book Now</a>
        </div>
      </div>
      
      <div class="card" data-id="13">
        <img src="images/Picture13.png" alt="Billboard 13" class="zoomable">
        <div class="card-body">
          <h3>Billboard 13 <span class="status-badge status-available">Available</span></h3>
          <p>Perfect for event advertising.</p>
          <p>ABUJA - ALONG MUHAMMAD BUHARI OFF PRINTING AND MINITING FTF OLD CBN</p>
          <p>BOARD SIZE: 80FT X 30FT</p>
        </div>
        <div class="card-footer">
          <div style="font-size:0.95rem; color:#222; font-weight:normal; margin-top:0.5rem;">₦280,000/month</div>
          <a href="booking.php?location=ABUJA%20-%20ALONG%20MUHAMMAD%20BUHARI%20OFF%20PRINTING%20AND%20MINITING%20FTF%20OLD%20CBN" class="btn">Book Now</a>
        </div>
      </div>
    </div>
    
    <!-- Modal for zoomed image -->
    <div id="imgModal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100vw;height:100vh;background:rgba(0,0,0,0.8);align-items:center;justify-content:center;">
      <span id="closeModal" style="position:absolute;top:30px;right:50px;font-size:3rem;color:#fff;cursor:pointer;z-index:10001;">&times;</span>
      <img id="modalImg" src="" alt="Zoomed Billboard" style="max-width:90vw;max-height:80vh;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.5);z-index:10000;">
    </div>
    
    <script>
      // Initialize availability data in localStorage if not exists
      if (!localStorage.getItem('billboardAvailability')) {
        const availability = {};
        for (let i = 1; i <= 13; i++) {
          availability[i] = true; // true means available
        }
        localStorage.setItem('billboardAvailability', JSON.stringify(availability));
      }
      
      // Load availability status for each billboard
      function loadAvailabilityStatus() {
        const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
        
        document.querySelectorAll('.card').forEach(card => {
          const id = card.getAttribute('data-id');
          const isAvailable = availability[id];
          const statusBadge = card.querySelector('.status-badge');
          const bookButton = card.querySelector('.btn');
          
          if (isAvailable) {
            statusBadge.className = 'status-badge status-available';
            statusBadge.textContent = 'Available';
            bookButton.disabled = false;
          } else {
            statusBadge.className = 'status-badge status-unavailable';
            statusBadge.textContent = 'Unavailable';
            bookButton.disabled = true;
          }
        });
        
        // Update admin panel toggles
        updateAdminToggles();
      }
      
      // Toggle availability for a billboard
      function toggleAvailability(id) {
        const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
        availability[id] = !availability[id];
        localStorage.setItem('billboardAvailability', JSON.stringify(availability));
        
        loadAvailabilityStatus();
      }
      
      // Update admin toggle buttons
      function updateAdminToggles() {
        const availability = JSON.parse(localStorage.getItem('billboardAvailability'));
        const adminPanel = document.querySelector('.availability-list');
        
        let html = '';
        for (let i = 1; i <= 13; i++) {
          const isAvailable = availability[i];
          html += `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; padding: 0.5rem; background: white; border-radius: 4px;">
              <span>Billboard ${i}</span>
              <button class="availability-toggle ${isAvailable ? '' : 'unavailable'}" onclick="toggleAvailability(${i})">
                ${isAvailable ? 'Available' : 'Unavailable'}
              </button>
            </div>
          `;
        }
        
        adminPanel.innerHTML = html;
      }
      
      // Toggle admin panel visibility
      function toggleAdminPanel() {
        const panel = document.getElementById('adminPanel');
        panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
      }
      
      // Zoom modal functionality
      document.querySelectorAll('.zoomable').forEach(img => {
        img.addEventListener('click', function() {
          document.getElementById('modalImg').src = this.src;
          document.getElementById('imgModal').style.display = 'flex';
        });
      });
      
      document.getElementById('closeModal').onclick = function() {
        document.getElementById('imgModal').style.display = 'none';
      };
      
      document.getElementById('imgModal').onclick = function(e) {
        if(e.target === this) this.style.display = 'none';
      };
      
      // Load availability status on page load
      window.addEventListener('DOMContentLoaded', loadAvailabilityStatus);
    </script>
  </section>
  <footer>
    <p>&copy; 2025 Mega Brand. All rights reserved.</p>
    <div class="social-media">
      <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
      <a href="#"><img src="images/twitter.png" alt="Twitter"></a>
      <a href="#"><img src="images/instagram.png" alt="Instagram"></a>
    </div>
  </footer>
</body>
</html>