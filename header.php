<header>
    
<div class="header-left">
  <?php 
  if (isset($_SESSION['Username'])): ?>
    <a href="editProfile.php">Welcome, <?php echo htmlspecialchars($_SESSION['Username']); ?></a>
  <?php else: ?>
    <a href="login.php">Log in</a>
  <?php endif; ?>
</div>

<div class="header-center">
  <?php
  if (isset($_SESSION['UserRole']) && $_SESSION['UserRole'] === 'admin'): ?>
    <a href="adminDashboard.php">Dashboard</a>
    <a href="addVolunteer.php">Add Volunteer Opportunity</a>
    <a href="homepage.php" id="icon"> 
    <img src="images/zfeedbackicon2.png" alt="Feedback" class="feedback-icon"></a>
    <a href="viewVolunteer.php">View Volunteer Opportunities</a>
  <?php else: ?>
    <a href="viewVolunteer.php">Volunteer</a>
    <a href="volunteerHistory.php">Volunteer History</a>
    <a href="homepage.php" id="icon"> 
      <img src="images/zfeedbackicon2.png" alt="Feedback" class="feedback-icon"></a>
    <a href="donationHistory.php">Donation History</a>
    <a href="donateFood.php">Donate</a>
  <?php endif; ?>
</div>

<div class="header-right"> 
  <a href="logout.php">Log Out</a>
  </div>

</header>