<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<title>View Reservation</title>
<style>
 /* Reset defaults and set font */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Base page layout and background */
body {
    background-color: #f4f7f9;
    color: #333333;
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Style the search form card */
form {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    width: 100%;
    max-width: 500px;
    margin-bottom: 30px;
}

/* Style the text instruction label */
label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #444444;
    margin-bottom: 12px;
}

/* Style the phone number input field */
input[type="tel"] {
    width: 100%;
    padding: 12px;
    border: 2px solid #d1d9e0;
    border-radius: 8px;
    font-size: 16px;
    color: #333333;
    outline: none;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 20px;
}

/* Highlight input field when active/clicked */
input[type="tel"]:focus {
    border-color: #0066cc;
    box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
}

/* Shared structural layout properties across both form buttons */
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

/* Style the submit action button */
input[type="submit"] {
    background-color: #0066cc;
    color: #ffffff;
}

/* Submit button hover effect */
input[type="submit"]:hover {
    background-color: #004499;
    box-shadow: 0 4px 10px rgba(0, 102, 204, 0.2);
}

/* Style the new back button link */
.btn-back {
    background-color: #6c757d;
    color: #ffffff;
    margin-top: 12px;
}

/* Back button hover effect */
.btn-back:hover {
    background-color: #5a6268;
    box-shadow: 0 4px 10px rgba(108, 117, 125, 0.2);
}

/* Active click effect for buttons */
input[type="submit"]:active,
.btn-back:active {
    transform: scale(0.99);
}

/* Style the PHP results data table */
table {
    border-collapse: collapse !important;
    border: none !important; /* Overrides raw HTML border="1px" attribute */
    background-color: #ffffff;
    width: 100%;
    max-width: 800px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    border-radius: 12px;
    overflow: hidden; /* Cleans table edge corners */
}

/* Style the table header row labels */
th {
    background-color: #0066cc !important;
    color: #ffffff !important;
    font-weight: 600;
    padding: 14px 18px;
    text-align: left;
    border: none !important;
}

/* Style the internal data cell item contents */
td {
    padding: 14px 18px;
    color: #444444;
    border-bottom: 1px solid #eef2f5 !important;
    border-left: none !important;
    border-right: none !important;
    border-top: none !important;
    transition: color 0.3s ease;
}

/* Zebra stripe shading grid backgrounds */
tbody tr:nth-child(even) {
    background-color: #f8fafc;
}

/* Live visual hover highlight rows effect */
tbody tr:hover {
    background-color: #7cadc0;
}

/* Changes text visibility color dynamically to handle light text against dark teal hover backgrounds */
tbody tr:hover td {
    color: #ffffff;
}

/* Style the 0 results feedback box wrapper */
.no-results {
    background-color: #ffebe6;
    color: #de350b;
    padding: 15px 25px;
    border-radius: 8px;
    width: 100%;
    max-width: 500px;
    font-weight: 600;
    border: 1px solid #ffbdad;
    text-align: center;
}
</style>
</head>
<body>

<form action="" method="post">
  <label for="phonenum">Enter the phone number to view reservations:</label>
  <input type="tel" id="phonenum" name="phonenum" placeholder="05********" pattern="05[013-9][0-9]{7}" required>
  <input type="submit" value="Check for Reservations" name="submit">
  <!-- Added Back to Booking Button -->
  <a href="booking.html" class="btn-back">Back</a>
</form>

<?php
if(isset($_POST['submit'])){
    // Create connection
    $conn = new mysqli("localhost", "root", "", "padel_db");
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    //Select
    $phonenum = $_POST['phonenum'];
    $sql = "SELECT * FROM reservations WHERE phone = '$phonenum'"; 
    $result = $conn->query($sql);
    
    //output data of each row
    if ($result->num_rows > 0) {
        echo '<table border="1px" align="center">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Branch</th>
                        <th>Period</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>';
                
        while ($row = $result->fetch_assoc()) { 
            echo '<tr>
                    <td>' . $row["name"] . '</td> 
                    <td>' . $row["date"] . '</td>
                    <td>' . $row["branch"] . '</td> 
                    <td>' . $row["period"] . '</td> 
                    <td>' . $row["time"] . '</td> 
                  </tr>'; 
        }
        echo '   </tbody>
              </table>';
    } else {
        echo "<div class='no-results'>No reservations found for this number.</div>";
    }

    $conn->close();
}
?>

</body>
</html>
