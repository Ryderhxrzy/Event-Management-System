<?php
session_start();

include_once '../includes/config/db_connect.php';

date_default_timezone_set('Asia/Manila');

if (isset($_SESSION['user_email'])) {
  $user_email = $_SESSION['user_email']; // Get the email from the session
  $profile_picture = isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : '../assets/image/default_profile.jpg';

  // Initialize user data
  $user_course = '';
  $user_year_level = '';
  $user_section = '';
  $user_type = ''; // Declare variable to store the user type

  // Fetch the current user's course, year_level, section, and user_type from the user_information table using the email
  $user_query = "SELECT course, year_level, section, user_type, email FROM user_information WHERE email = '$user_email'";
  $user_result = mysqli_query($conn, $user_query);

  if ($user_result && mysqli_num_rows($user_result) > 0) {
      $user_data = mysqli_fetch_assoc($user_result);
      
      // Set the variables
      $user_course = $user_data['course'];
      $user_year_level = $user_data['year_level'];
      $user_section = $user_data['section'];
      $user_type = $user_data['user_type']; // Store the user_type

      // Optional: store in session if needed elsewhere
      $_SESSION['user_course'] = $user_course;
      $_SESSION['user_year_level'] = $user_year_level;
      $_SESSION['user_section'] = $user_section;
      $_SESSION['user_type'] = $user_type; // Store the user_type in session if needed
  } else {
      echo 'Error fetching user data: ' . mysqli_error($conn);
  }
} else {
  // If the email is not set in the session, handle it as an error or redirect
  echo 'User not logged in or email not set in session';
}

$query = "SELECT e.title, ep.event_id, ep.payment_status, ep.payment_type, ep.payment_proof
          FROM event_participants ep
          JOIN events e ON ep.event_id = e.event_id
          WHERE ep.email = '$user_email'";

$result = mysqli_query($conn, $query);
$events = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = $row;
    }
}


// Display success or error messages if available
if (isset($_SESSION['message']) && isset($_SESSION['message_type'])) {
    echo "<script>
        Swal.fire({
            icon: '" . $_SESSION['message_type'] . "',
            title: '" . ucfirst($_SESSION['message_type']) . "!',
            text: '" . $_SESSION['message'] . "',
            timer: 2000,
            showConfirmButton: false
        });
    </script>";
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/designs/styles.css">
<script src="assets/js/script.js"></script>
<nav class="mnb navbar navbar-default navbar-fixed-top">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
        <span class="sr-only">Toggle navigation</span>
        <i class="ic fa fa-bars"></i>
      </button>
      <div style="padding: 15px 0; margin-left: 5px">
         <a href="#" id="msbo"><i class="ic fa fa-bars"></i></a>
      </div>
    </div>
    <div id="navbar" class="navbar-collapse collapse">
      <ul class="nav navbar-nav navbar-right">
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
            <img src="<?php echo htmlspecialchars($profile_picture); ?>" class="profile-user" alt="">
            <?php echo htmlspecialchars($user_email); ?>
            <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a href="my_profile.php" style="border-bottom: 1px solid rgb(231,231,231);"><i class="fa fa-user"></i> My Profile</a></li>
            <li><a href="../includes/logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!--msb: main sidebar-->
<div class="msb" id="msb">
        <nav class="navbar navbar-default" role="navigation">
            <div class="navbar-header">
                <div class="brand-wrapper">
                    <div class="brand-name-wrapper">
                      <div class="datetime-display">
                          <div class="date"><?php echo date('F d, Y'); ?></div>
                          <div class="time" id="currentTime"></div>
                      </div>
                    </div>
                </div>
            </div>

            <div class="side-menu-container">
                <ul class="nav navbar-nav">
                    <div class="text-center">
                        <img src="../assets/image/bcp.png" style="height: 100%; width: 120px;" alt="">
                    </div>
                    <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                    <li><a href="event-details.php"><i class="fa fa-file-text"></i> Event Details</a></li>
                    <li><a href="payment.php"><i class="fa fa-money"></i> Payment</a></li>
                    <li><a href="calendar.php"><i class="fa fa-calendar"></i> Calendar</a></li>
                </ul>
            </div>
        </nav>
    </div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<script>
  (function(){
    $('#msbo').on('click', function(){
      $('body').toggleClass('msb-x');
    });
  }());

  $(document).ready(function() {
    // Set the active class on the clicked sidebar item
    $('.msb .navbar-nav li').on('click', function() {
      // Remove 'active' class from all items
      $('.msb .navbar-nav li').removeClass('active');
      
      // Add 'active' class to the clicked item
      $(this).addClass('active');
    });

    var currentUrl = window.location.href; // Get the current URL

    $('.msb .navbar-nav li a').each(function() {
      // If the link's href matches the current URL, add 'active' to its parent <li>
      if (this.href === currentUrl) {
        $(this).parent().addClass('active');
      }
    });
  });

  function updateTime() {
    const options = {
        timeZone: 'Asia/Manila',
        hour: 'numeric',
        minute: 'numeric',
        second: 'numeric',
        hour12: true
    };
    
    document.getElementById('currentTime').textContent = 
        new Date().toLocaleString('en-US', options);
}

// Update time every second
setInterval(updateTime, 1000);
// Initial call
updateTime();
</script>