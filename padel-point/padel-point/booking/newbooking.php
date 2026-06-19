<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<title>New Reservation</title>
<style>
/* Reset defaults and set font */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Base page layout and full-screen background */
body {
    background-image: url('bookingbackground.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    color: #333333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Style the dynamic database confirmation messaging text */
.php-message {
    text-align: center;
    font-size: 15px;
    line-height: 1.6;
    margin-top: 15px;
    color: #333333;
    font-weight: 600;
}

/* Central layout structure to position the card container */
.page-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

/* Style the form card container */
form {
    background-color: #ffffff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
    width: 100%;
    max-width: 500px;
    text-align: left; 
}

/* Style form labels */
label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #444444;
    margin-bottom: 6px;
    margin-top: 14px;
}

/* Clear initial layout margins for the very first label */
label:first-of-type {
    margin-top: 0;
}

/* Style all standard input fields and dropdown menus */
input[type="text"],
input[type="tel"],
input[type="date"],
select {
    width: 100%;
    padding: 12px;
    border: 2px solid #d1d9e0;
    border-radius: 8px;
    font-size: 15px;
    color: #333333;
    background-color: #ffffff;
    outline: none;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Standardize look of native arrow elements on dropdown selections */
select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://w3.org' viewBox='0 0 24 24' fill='none' stroke='%23444444' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 40px;
}

/* Highlight style when field is clicked or active */
input[type="text"]:focus,
input[type="tel"]:focus,
input[type="date"]:focus,
select:focus {
    border-color: #0066cc;
    box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
}

/* Base button styles shared across submit and back buttons */
input[type="submit"],
.btn-back {
    display: block;
    width: 100%;
    text-align: center;
    text-decoration: none;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

/* Submit button color theme */
input[type="submit"] {
    background-color: #0066cc;
    color: #ffffff;
    margin-top: 20px;
}

input[type="submit"]:hover {
    background-color: #004499;
    box-shadow: 0 4px 12px rgba(0, 102, 204, 0.2);
}

/* Back button color theme */
.btn-back {
    background-color: #6c757d;
    color: #ffffff;
    margin-top: 12px;
}

.btn-back:hover {
    background-color: #5a6268;
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
}

/* Interactive click down state for buttons */
input[type="submit"]:active,
.btn-back:active {
    transform: scale(0.99);
}

/* Added styling for the registration message alert box */
.register-alert {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
    padding: 15px;
    margin-top: 20px;
    border-radius: 8px;
    text-align: center;
    width: 100%;
    max-width: 500px;
    font-weight: 600;
}
.register-alert a {
    color: #533f03;
    text-decoration: underline;
}
</style>
</head>
<body>

<main class="page-content">
    <form action="" method="post"> <!--creating a form to collect reservation information-->
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" >
      
      <label for="phonenum">Phone Number:</label>
      <input type="tel" id="phonenum" name="phonenum" placeholder="05********" pattern="05[013-9][0-9]{7}" >
      
      <label for="date">Date:</label>
      <input type="date" id="date" name="date" >
      
      <label for="branch">Branch:</label>
      <select id="branch" name="branch">
        <option value="Arrass">Arrass</option>
        <option value="Unaizah">Unaizah</option>
        <option value="Buraydah">Buraydah</option>
      </select>
      
      <label for="period">Period:</label>
      <select id="period" name="period">
        <option value="1 Hour">1 Hour</option>
        <option value="1.5 Hours">1.5 Hours</option>
        <option value="2 Hours">2 Hours</option>
      </select>
      
      <label for="time">Time:</label>
      <select id="time" name="time">
        <option value="4:00 pm">4:00 pm</option>
        <option value="4:30 pm">4:30 pm</option>
        <option value="5:00 pm">5:00 pm</option>
        <option value="5:30 pm">5:30 pm</option>
        <option value="6:00 pm">6:00 pm</option>
        <option value="6:30 pm">6:30 pm</option>
        <option value="7:00 pm">7:00 pm</option>
        <option value="7:30 pm">7:30 pm</option>
        <option value="8:00 pm">8:00 pm</option>
        <option value="8:30 pm">8:30 pm</option>
        <option value="9:00 pm">9:00 pm</option>
        <option value="9:30 pm">9:30 pm</option>
        <option value="10:00 pm">10:00 pm</option>
      </select>
      
      <input type="submit" value="Submit" name="submit">
      <!-- Back to Booking button -->
      <a href="booking.html" class="btn-back">Back</a>
    </form>

    <?php
    if(isset($_POST['submit'])){
       if(empty($_POST['name'])|| empty($_POST['phonenum']) || empty($_POST['date'])){
         echo '<script>alert("Please Enter All Fields")</script>'; 
       } else {
         // Create connection
         $conn = new mysqli("localhost", "root", "", "padel_db");
         // Check connection
         if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
         }
         
         $name = $_POST['name'];
         $phone = $_POST['phonenum'];
         $date = $_POST['date'];
         $branch = $_POST['branch'];
         $period = $_POST['period'];
         $time = $_POST['time'];

         // Check if phone number exists in 'users' table using a prepared statement
         $check_sql = "SELECT phone FROM users WHERE phone = ?";
         $stmt_check = $conn->prepare($check_sql);
         $stmt_check->bind_param("s", $phone);
         $stmt_check->execute();
         $result_check = $stmt_check->get_result();

         if($result_check->num_rows > 0) {
             // Phone exists: proceed to insert into reservations
             $insert_sql = "INSERT INTO reservations (name, phone, date, branch, period, time) VALUES (?, ?, ?, ?, ?, ?)";
             $stmt_insert = $conn->prepare($insert_sql);
             $stmt_insert->bind_param("ssssss", $name, $phone, $date, $branch, $period, $time);
             
             echo '<div class="php-message">';
             if ($stmt_insert->execute() === TRUE) {
                echo "<h2 style='color:white;'>New record created successfully</h2>";
             } else {
                echo "Error: " . $stmt_insert->error;
             }
             echo '</div>';
             $stmt_insert->close();
         } else {
             // Phone does not exist: show registration notice with link
             echo '<div class="register-alert">';
             echo 'Please register before making a reservation. ';
             echo '<a href="../Padel-login/registration.html">Click here to register</a>';
             echo '</div>';
         }
         
         $stmt_check->close();
         $conn->close();
       }
    }
    ?>
</main>

</body>
</html>
