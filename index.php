<?php
session_start();
$admin_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!doctype html>
<html>
  <head>
    <title>Garage Management System</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <nav class="navbar">
      <div class="nav-container">
        <div class="nav-logo">AutoCare Garage</div>
        <ul class="nav-menu">
          <li><a href="#home" class="nav-link active" onclick="showSection('home')">Home</a></li>
          <li><a href="#booking" class="nav-link" onclick="showSection('booking')">Service Booking</a></li>
          <li><a href="#tracking" class="nav-link" onclick="showSection('tracking')">Vehicle Status</a></li>
          <li><a href="#spareparts" class="nav-link" onclick="showSection('spareparts')">Spare Parts</a></li>
          <li><a href="#admin" class="nav-link" onclick="showSection('admin')">Admin Panel</a></li>
        </ul>
      </div>
    </nav>

    <main class="main-content">

      <!-- HOME SECTION -->
      <section id="home" class="section active">
        <div class="hero">
          <h1>Welcome to AutoCare Garage</h1>
          <p>Your Trusted Partner for Vehicle Service &amp; Maintenance</p>
          <button onclick="showSection('booking')" style="background-color:#007bff;color:white;padding:12px 30px;border:none;border-radius:5px;font-size:16px;cursor:pointer;margin-top:20px;">Book a Service</button>
        </div>

        <div class="services-overview">
          <h2>Our Services</h2>
          <div class="service-grid">
            <div class="service-card"><h3>General Service</h3><p>Complete vehicle checkup and maintenance</p><span style="color:#007bff;font-weight:bold;">Starting at ₹1,500</span></div>
            <div class="service-card"><h3>Oil Change</h3><p>Premium quality engine oil replacement</p><span style="color:#007bff;font-weight:bold;">Starting at ₹800</span></div>
            <div class="service-card"><h3>Brake Service</h3><p>Complete brake inspection and repair</p><span style="color:#007bff;font-weight:bold;">Starting at ₹1,200</span></div>
            <div class="service-card"><h3>Wheel Alignment</h3><p>Precision wheel balancing and alignment</p><span style="color:#007bff;font-weight:bold;">Starting at ₹600</span></div>
          </div>
        </div>

        <div class="offers-section">
          <h2>Current Offers</h2>
          <div class="offer-card" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:30px;border-radius:10px;margin:20px 0;">
            <h3 style="margin:0 0 10px 0;">Summer Special - 20% OFF</h3>
            <p style="margin:0 0 10px 0;">Get 20% discount on all general services this month!</p>
            <p style="margin:0;font-size:14px;opacity:0.9;">Use Code: SUMMER20</p>
          </div>
        </div>

        <div class="testimonials">
          <h2>Customer Testimonials</h2>
          <div class="testimonial-grid">
            <div class="testimonial-card"><p>"Excellent service! My car runs like new. Highly recommended!"</p><strong>- Rajesh Kumar</strong></div>
            <div class="testimonial-card"><p>"Professional staff and transparent billing. Very satisfied!"</p><strong>- Priya Sharma</strong></div>
            <div class="testimonial-card"><p>"Quick turnaround time and quality work. Will come again!"</p><strong>- Amit Patel</strong></div>
          </div>
        </div>

        <div class="contact-section">
          <h2>Contact Us</h2>
          <div class="contact-info">
            <p><strong>Address:</strong> 123 Service Road, Auto Hub, Mumbai - 400001</p>
            <p><strong>Phone:</strong> +91 98765 43210</p>
            <p><strong>Email:</strong> info@autocaregarage.in</p>
            <p><strong>Working Hours:</strong> Mon - Sat: 9:00 AM - 7:00 PM</p>
          </div>
        </div>
      </section>

      <!-- BOOKING SECTION -->
      <section id="booking" class="section">
        <div class="section-header">
          <h1>Service Booking</h1>
          <p>Book your vehicle service appointment online</p>
        </div>

        <?php if (isset($_GET['booking']) && $_GET['booking'] === 'success'): ?>
          <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:15px 20px;border-radius:8px;max-width:600px;margin:0 auto 20px auto;">
            ✅ <strong>Booking Confirmed!</strong> We'll see you on your scheduled date.
          </div>
        <?php endif; ?>

        <div class="booking-form-container">
          <form method="POST" action="api/booking.php" class="booking-form">
            <div class="form-group">
              <label>Customer Name</label>
              <input type="text" name="customerName" required placeholder="Enter your name">
            </div>
            <div class="form-group">
              <label>Vehicle Number</label>
              <input type="text" name="vehicleNumber" required placeholder="e.g., MH-01-AB-1234">
            </div>
            <div class="form-group">
              <label>Service Type</label>
              <select name="serviceType" required>
                <option value="">Select Service</option>
                <option>General Service</option>
                <option>Oil Change</option>
                <option>Brake Service</option>
                <option>Wheel Alignment</option>
                <option>AC Service</option>
                <option>Battery Replacement</option>
                <option>Engine Repair</option>
              </select>
            </div>
            <div class="form-group">
              <label>Service Date</label>
              <input type="date" name="serviceDate" required>
            </div>
            <div class="form-group">
              <label>Service Time</label>
              <input type="time" name="serviceTime" required>
            </div>
            <button type="submit" style="background-color:#28a745;color:white;padding:12px 30px;border:none;border-radius:5px;font-size:16px;cursor:pointer;width:100%;">Confirm Booking</button>
          </form>
        </div>
      </section>

      <!-- TRACKING SECTION -->
      <section id="tracking" class="section">
        <div class="section-header">
          <h1>Vehicle Status Tracking</h1>
          <p>Track your vehicle service progress</p>
        </div>
        <div class="tracking-container">
          <form method="POST" action="api/track.php" class="tracking-form">
            <div class="form-group">
              <label>Enter Vehicle Number</label>
              <input type="text" name="vehicleNumber" placeholder="e.g., MH-01-AB-1234" value="<?= htmlspecialchars($_POST['vehicleNumber'] ?? '') ?>">
            </div>
            <button type="submit" style="background-color:#007bff;color:white;padding:12px 30px;border:none;border-radius:5px;font-size:16px;cursor:pointer;">Track Status</button>
          </form>
          <?php
          $track = $_SESSION['track_result'] ?? null;
          if ($track && isset($_GET['tracking'])) {
              unset($_SESSION['track_result']);
              $v = $track['vehicle'];
              $d = $track['data'];
              if ($d):
                  $stages = [
                      ['name' => 'Vehicle Received',   'class' => $d['stage'] >= 1 ? 'completed' : 'pending'],
                      ['name' => 'Service In Progress','class' => $d['stage'] >= 2 ? ($d['stage'] === 2 ? 'current' : 'completed') : 'pending'],
                      ['name' => 'Service Completed',  'class' => $d['stage'] >= 3 ? 'completed' : 'pending'],
                  ];
          ?>
          <div class="tracking-result">
            <div class="status-card">
              <h3>Vehicle Status: <?= htmlspecialchars($d['status']) ?></h3>
              <p><strong>Vehicle Number:</strong> <?= htmlspecialchars($v) ?></p>
              <p><strong>Customer:</strong> <?= htmlspecialchars($d['customer']) ?></p>
              <p><strong>Service Type:</strong> <?= htmlspecialchars($d['service']) ?></p>
              <div class="status-timeline">
                <?php foreach ($stages as $stage): ?>
                <div class="timeline-item">
                  <div class="timeline-dot <?= $stage['class'] ?>"></div>
                  <div><?= $stage['name'] ?></div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <?php else: ?>
          <div class="tracking-result">
            <div class="status-card" style="background-color:#fff3cd;border-left:4px solid #ffc107;">
              <h3>No Record Found</h3>
              <p>Vehicle <strong><?= htmlspecialchars($v) ?></strong> is not in our system.</p>
              <p style="margin-top:15px;">Please check the number or contact us.</p>
            </div>
          </div>
          <?php endif; endif; ?>
          <div id="trackingResult" class="tracking-result"></div>
        </div>
      </section>

      <!-- SPARE PARTS SECTION -->
      <section id="spareparts" class="section">
        <div class="section-header">
          <h1>Spare Parts Catalogue</h1>
          <p>Search for available spare parts and check their prices</p>
        </div>
        <div class="spareparts-container">
          <div class="spareparts-search">
            <div class="form-group">
              <label for="partSearch">Search Part</label>
              <select id="partSearch" onchange="searchPart()">
                <option value="">Select a part</option>
              </select>
            </div>
          </div>
          <div id="partResult" class="part-result"></div>
        </div>
      </section>

      <!-- ADMIN SECTION -->
      <section id="admin" class="section">
        <div class="section-header">
          <h1>Admin Panel</h1>
          <p>Billing &amp; Work Management</p>
        </div>

        <?php if (!$admin_logged_in): ?>
        <div id="loginContainer" class="login-container">
          <div class="login-box">
            <h2>Admin Login</h2>
            <?php if (isset($_GET['login']) && $_GET['login'] === 'fail'): ?>
              <p style="color:#dc3545;text-align:center;margin-bottom:15px;">❌ Invalid username or password.</p>
            <?php endif; ?>
            <form method="POST" action="api/login.php" class="login-form">
              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Enter username">
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter password">
              </div>
              <button type="submit" style="background-color:#007bff;color:white;padding:12px 30px;border:none;border-radius:5px;font-size:16px;cursor:pointer;width:100%;">Login</button>
            </form>
            <p style="margin-top:15px;font-size:14px;color:#666;">Demo credentials: admin / 1234</p>
          </div>
        </div>
        <?php else: ?>

        <div id="adminDashboard" class="admin-dashboard">
          <div class="admin-header">
            <h2>Welcome, Admin</h2>
            <a href="api/logout.php"><button style="background-color:#dc3545;color:white;padding:8px 20px;border:none;border-radius:5px;cursor:pointer;">Logout</button></a>
          </div>

          <div class="admin-tabs">
            <button class="tab-btn active" onclick="showAdminTab('work')">Work Section</button>
            <button class="tab-btn" onclick="showAdminTab('billing')">Billing Section</button>
            <button class="tab-btn" onclick="showAdminTab('parts')">Spare Parts</button>
          </div>

          <!-- WORK TAB -->
          <div id="workTab" class="admin-tab-content active">
            <h3>Work Management</h3>
            <?php if (isset($_GET['work']) && $_GET['work'] === 'assigned'): ?>
              <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:12px 20px;border-radius:8px;margin-bottom:20px;">✅ Work assigned successfully!</div>
            <?php endif; ?>
            <div class="work-assignment">
              <h4>Assign New Job</h4>
              <form method="POST" action="api/work.php" class="work-form">
                <div class="form-row">
                  <div class="form-group">
                    <label>Vehicle Number</label>
                    <input type="text" name="vehicle" required>
                  </div>
                  <div class="form-group">
                    <label>Work Type</label>
                    <select name="workType" required>
                      <option value="">Select Work</option>
                      <option>General Service</option>
                      <option>Engine Repair</option>
                      <option>Body Work</option>
                      <option>Paint Job</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Mechanic Name</label>
                    <input type="text" name="mechanic" required>
                  </div>
                </div>
                <button type="submit" style="background-color:#28a745;color:white;padding:10px 25px;border:none;border-radius:5px;cursor:pointer;">Assign Work</button>
              </form>
            </div>

            <div class="ongoing-work">
              <h4>Ongoing Work</h4>
              <table class="work-table">
                <thead>
                  <tr><th>Vehicle No.</th><th>Work Type</th><th>Mechanic</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                  <?php
                  $jobs = json_decode(file_get_contents(__DIR__ . '/data/jobs.json'), true) ?? [];
                  foreach ($jobs as $i => $job):
                    $is_done = $job['status'] === 'Completed';
                    $badge_color = $is_done ? '#28a745' : '#ffc107';
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($job['vehicle']) ?></td>
                    <td><?= htmlspecialchars($job['workType']) ?></td>
                    <td><?= htmlspecialchars($job['mechanic']) ?></td>
                    <td><span style="background-color:<?= $badge_color ?>;color:white;padding:4px 12px;border-radius:12px;font-size:12px;"><?= $job['status'] ?></span></td>
                    <td>
                      <?php if (!$is_done): ?>
                        <form method="POST" action="api/work.php" style="display:inline;">
                          <input type="hidden" name="complete_index" value="<?= $i ?>">
                          <button type="submit" style="padding:4px 10px;font-size:12px;cursor:pointer;background-color:#28a745;color:white;border:none;border-radius:5px;">Mark as Completed</button>
                        </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- BILLING TAB -->
          <div id="billingTab" class="admin-tab-content">
            <h3>Billing Management</h3>
            <div class="billing-form-section">
              <h4>Generate Bill</h4>
              <form method="POST" action="api/billing.php" class="billing-form">
                <div class="form-row">
                  <div class="form-group"><label>Vehicle Number</label><input type="text" name="billVehicle" required></div>
                  <div class="form-group"><label>Customer Name</label><input type="text" name="billCustomer" required></div>
                </div>
                <div class="form-row">
                  <div class="form-group"><label>Service</label><input type="text" name="billService" required></div>
                  <div class="form-group"><label>Amount (₹)</label><input type="number" name="billAmount" required min="0"></div>
                </div>
                <div class="form-row">
                  <div class="form-group"><label>Parts Cost (₹)</label><input type="number" name="billParts" value="0" min="0"></div>
                  <div class="form-group"><label>Discount (%)</label><input type="number" name="billDiscount" value="0" min="0" max="100"></div>
                </div>
                <button type="submit" style="background-color:#007bff;color:white;padding:10px 25px;border:none;border-radius:5px;cursor:pointer;">Generate Bill</button>
              </form>
            </div>

            <?php
            $bill = $_SESSION['last_bill'] ?? null;
            if ($bill): unset($_SESSION['last_bill']); ?>
            <div class="bill-display">
              <div class="bill-header">
                <h2>AutoCare Garage</h2>
                <p>123 Service Road, Auto Hub, Mumbai - 400001</p>
                <p>Phone: +91 98765 43210</p>
              </div>
              <div class="bill-details">
                <div class="bill-row"><strong>Bill No:</strong><span><?= htmlspecialchars($bill['number']) ?></span></div>
                <div class="bill-row"><strong>Date:</strong><span><?= htmlspecialchars($bill['date']) ?></span></div>
                <div class="bill-row"><strong>Customer:</strong><span><?= htmlspecialchars($bill['customer']) ?></span></div>
                <div class="bill-row"><strong>Vehicle:</strong><span><?= htmlspecialchars($bill['vehicle']) ?></span></div>
                <div class="bill-row"><strong>Service:</strong><span><?= htmlspecialchars($bill['service']) ?></span></div>
                <hr style="margin:20px 0;">
                <div class="bill-row"><strong>Service Charge:</strong><span>₹<?= number_format($bill['amount'], 2) ?></span></div>
                <div class="bill-row"><strong>Parts Cost:</strong><span>₹<?= number_format($bill['parts'], 2) ?></span></div>
                <div class="bill-row"><strong>Subtotal:</strong><span>₹<?= number_format($bill['subtotal'], 2) ?></span></div>
                <div class="bill-row"><strong>Discount (<?= $bill['discount'] ?>%):</strong><span style="color:#dc3545;">-₹<?= number_format($bill['discount_amount'], 2) ?></span></div>
                <div class="bill-row"><strong>GST (18%):</strong><span>₹<?= number_format($bill['tax'], 2) ?></span></div>
              </div>
              <div class="bill-total">Total Amount: ₹<?= number_format($bill['total'], 2) ?></div>
              <p style="text-align:center;margin-top:30px;color:#666;">Thank you for your business!</p>
            </div>
            <?php endif; ?>
          </div>

          <!-- PARTS TAB -->
          <div id="partsTab" class="admin-tab-content">
            <h3>Spare Parts Inventory Management</h3>
            <?php if (isset($_GET['part'])): ?>
              <?php if ($_GET['part'] === 'added'): ?>
                <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:12px 20px;border-radius:8px;margin-bottom:20px;">✅ Part added successfully!</div>
              <?php elseif ($_GET['part'] === 'removed'): ?>
                <div style="background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;padding:12px 20px;border-radius:8px;margin-bottom:20px;">🗑️ Part removed.</div>
              <?php elseif ($_GET['part'] === 'exists'): ?>
                <div style="background:#fff3cd;border:1px solid #ffc107;color:#856404;padding:12px 20px;border-radius:8px;margin-bottom:20px;">⚠️ Part already exists in inventory.</div>
              <?php endif; ?>
            <?php endif; ?>

            <div class="add-part-container">
              <h4>Add New Spare Part</h4>
              <form method="POST" action="api/parts.php" style="display:flex;gap:15px;align-items:flex-end;flex-wrap:wrap;">
                <div class="form-group" style="flex:2;min-width:200px;">
                  <label>Part Name</label>
                  <input type="text" name="partName" required placeholder="e.g., Oil Filter">
                </div>
                <div class="form-group" style="flex:1;min-width:120px;">
                  <label>Price (₹)</label>
                  <input type="number" name="partPrice" required placeholder="e.g., 500" min="0">
                </div>
                <div class="form-group" style="flex:1;min-width:120px;">
                  <label>Stock</label>
                  <input type="number" name="partStock" required placeholder="e.g., 20" min="0">
                </div>
                <button type="submit" name="action" value="add" style="padding:10px 20px;background-color:#28a745;color:white;border:none;border-radius:5px;cursor:pointer;height:44px;">Add Part</button>
              </form>
            </div>

            <div class="parts-table-container">
              <h4>Available Parts Inventory</h4>
              <table class="parts-table">
                <thead><tr><th>Part Name</th><th>Price</th><th>Stock</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                  <?php
                  $parts = json_decode(file_get_contents(__DIR__ . '/data/parts.json'), true) ?? [];
                  foreach ($parts as $i => $part):
                    $status = $part['stock'] > 5 ? 'Available' : 'Low Stock';
                    $sc = $status === 'Available' ? '#28a745' : '#ffc107';
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($part['name']) ?></td>
                    <td>₹<?= number_format($part['price'], 2) ?></td>
                    <td><?= $part['stock'] ?> units</td>
                    <td><span style="color:<?= $sc ?>;font-weight:bold;"><?= $status ?></span></td>
                    <td>
                      <form method="POST" action="api/parts.php" style="display:inline;" onsubmit="return confirm('Remove <?= htmlspecialchars($part['name']) ?>?')">
                        <input type="hidden" name="remove_index" value="<?= $i ?>">
                        <button type="submit" name="action" value="remove" style="padding:5px 10px;background-color:#dc3545;color:white;border:none;border-radius:5px;cursor:pointer;">Remove</button>
                      </form>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div><!-- /adminDashboard -->
        <?php endif; ?>
      </section>

    </main>

    <footer class="footer">
      <p>&copy; <?= date('Y') ?> AutoCare Garage. All rights reserved.</p>
    </footer>

    <script>
      // Spare parts data loaded via AJAX from PHP API
      let spareParts = [];

      fetch('api/parts_data.php')
        .then(r => r.json())
        .then(data => {
          spareParts = data;
          renderPartsDropdown();
        });

      function renderPartsDropdown() {
        const sel = document.getElementById('partSearch');
        if (!sel) return;
        sel.innerHTML = '<option value="">Select a part</option>';
        spareParts.forEach(p => {
          const opt = document.createElement('option');
          opt.value = p.name;
          opt.textContent = p.name;
          sel.appendChild(opt);
        });
      }

      function searchPart() {
        const name = document.getElementById('partSearch').value;
        const div = document.getElementById('partResult');
        if (!name) { div.innerHTML = ''; return; }
        const part = spareParts.find(p => p.name === name);
        if (part) {
          const sc = part.stock > 5 ? '#28a745' : '#ffc107';
          const st = part.stock > 5 ? 'Available' : 'Low Stock';
          div.innerHTML = `<div class="part-info-card"><h3>${part.name}</h3><p><strong>Price:</strong> ₹${part.price}</p><p><strong>Stock:</strong> ${part.stock} units</p><p><strong>Status:</strong> <span style="color:${sc};font-weight:bold;">${st}</span></p></div>`;
        }
      }

      function showSection(id) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        event.target.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      function showAdminTab(tab) {
        document.querySelectorAll('.admin-tab-content').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tab + 'Tab').classList.add('active');
        event.target.classList.add('active');
      }

      // Auto-show section if redirected with flash message
      <?php if (isset($_GET['booking']) && $_GET['booking'] === 'success'): ?>
        window.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
          document.getElementById('booking').classList.add('active');
        });
      <?php endif; ?>
      <?php if (isset($_GET['login']) && $_GET['login'] === 'fail'): ?>
        window.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
          document.getElementById('admin').classList.add('active');
        });
      <?php endif; ?>
      <?php if (isset($_GET['billing'])): ?>
        window.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
          document.getElementById('admin').classList.add('active');
          document.querySelectorAll('.admin-tab-content').forEach(t => t.classList.remove('active'));
          document.getElementById('billingTab').classList.add('active');
          document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
          document.querySelectorAll('.tab-btn')[1].classList.add('active');
        });
      <?php endif; ?>
      <?php if (isset($_GET['tracking'])): ?>
        window.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
          document.getElementById('tracking').classList.add('active');
        });
      <?php endif; ?>
        window.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
          document.getElementById('admin').classList.add('active');
          <?php if (isset($_GET['part'])): ?>
            document.querySelectorAll('.admin-tab-content').forEach(t => t.classList.remove('active'));
            document.getElementById('partsTab').classList.add('active');
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-btn')[2].classList.add('active');
          <?php endif; ?>
        });
      <?php endif; ?>
    </script>
  </body>
</html>
