<?php
include 'session.php';
include 'header.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FeedBack</title>
  <link rel="stylesheet" href="css/homepagestyle.css">
</head>
<body>


<main>
  <div class = "banner"></div>
  <!-- <h1>Let Us FeedBack To the Community</h1> -->
  <div class="content">
    <p class="highlight">"Every Meal Shared, Every Life Changed."</p>
    <p>
      Did you know that 733 million people go hungry every day? Yet, an estimated 3.5 billion kilograms 
      of food is wasted globally each day. At FeedBack, we are committed to bridging this gap by connecting 
      surplus food from donors to those in need, contributing to 
      <a href="https://www.un.org/sustainabledevelopment/hunger/" target="_blank" class="sdg2">Sustainable Development Goal 2 (Zero Hunger).</a> 
      Together, we can fight hunger and work towards a world where everyone has access to nutritious food. 
      Join us in making a difference!
    </p>
    <img src="images/SDG2.png" alt="SDG 2 Image" class="sdg2image">
    <h3>Meet our sponsors!</h3>
    <img src="images/sponsors.png" alt="SDG 2 Image" class="sponsorsimage">
    <h3>What can you do to help?</h3>
    <ol>
      <li>
        <strong>Donate Food:</strong> Share any extra food you have at home. Your donations 
        can help provide meals for those facing hunger in our community.
      </li>
      <li>
        <strong>Volunteer:</strong> Volunteer at a local soup kitchen to help serve meals and 
        support individuals experiencing hunger. Your time and effort can make a significant 
        difference in their lives.
      </li>
    </ol>
    <p>So what are you waiting for?</p>
    <div class="buttons">
    <!-- <img src="images/zdonationpic3.png" alt="Volunteer Image" class="donationpic3"> -->
    <a href="viewVolunteer.php">Volunteer Now!</a>
    <a href="donateFood.php">Donate Now!</a>
    <!-- <img src="images/zdonationpic4.png" alt="Donate Image" class="donationpic4"> -->
</div>
    
    
  </div>
</main>

<?php
include 'footer.php';
?>

</body>
</html>