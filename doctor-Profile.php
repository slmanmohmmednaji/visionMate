
<?php 
session_start();
$doctor_id =  $_SESSION['user_id'];

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionMate - Doctor Profile</title>
    <style>
        :root {
            --primary: #005b96;
            --primary-hover: rgba(0, 91, 150, 0.9);
            --secondary: #e0f7fa;
            --accent: #ffeb3b;
            --white: #ffffff;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-600: #4b5563;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--secondary);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Header - Same styling */
        header {
    background-color: var(--primary);
    color: var(--white);
    padding: 1rem 1.5rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .logo h1 {
        font-size: 1.5rem;
        font-weight: 700;
    }

    nav ul {
        display: flex;
        list-style: none;
        gap: 1.5rem;
    }

    nav a {
        color: var(--white);
        text-decoration: none;
        transition: color 0.2s;
    }

    nav a:hover {
        color: var(--accent);
    }

     
    .hero { 
      position: relative; 
      height: 60vh; 
      overflow: hidden; 
      margin-bottom: 2rem; 
    } 
     
    .hero-image { 
      width: 100%; 
      height: 100%; 
      object-fit: cover; 
      filter: brightness(0.7); 
    } 
     
    .hero-content { 
      position: absolute; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 100%; 
      display: flex; 
      flex-direction: column; 
      justify-content: center; 
      align-items: center; 
      text-align: center; 
      padding: 0 1rem; 
      color: var(--white); 
    } 
     
    .hero-title { 
      font-size: 3rem; 
      font-weight: 800; 
      line-height: 1.2; 
      margin-bottom: 1rem; 
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); 
    } 
     
    .hero-subtitle { 
      font-size: 1.25rem; 
      margin-bottom: 2rem; 
      max-width: 700px; 
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3); 
    } 
        /* Profile Card */
        .profile-card {
            background: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }

        .profile-info h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .profile-info p {
            color: var(--gray-600);
        }

        /* Profile Details */
        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .detail-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .detail-item span:first-child {
            color: var(--gray-600);
        }

        .detail-item span:last-child {
            color: var(--primary);
            font-weight: 500;
        }

        /* Schedule Table */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .schedule-table th,
        .schedule-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }

        .schedule-table th {
            background-color: var(--primary);
            color: var(--white);
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }
    </style>
</head>
<body>
    <!-- Same Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                    <path
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                    </path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <h1>VisionMate</h1>
            </div>
            <nav>
                <ul>
                    <!-- <li><a href="index.php">Home</a></li> -->
                    <li><a href="db_pages/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Profile Card -->
        <?php
                include 'db_pages/db_connect.php';

                $stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
                $stmt->bind_param("i", $doctor_id);
                $stmt->execute();
                
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $doctor = $result->fetch_assoc();
                    
                    $id = $doctor['id'];
                    $full_name= $doctor['full_name'];
                    $license_number = $doctor['license_number'];
                    $specialty= $doctor['specialty'];
                    $email = $doctor['email'];
                    $created_at = $doctor['created_at'];
                } else{
                    echo "erorr";
                }
            $stmt->close();
            $conn->close();
        ?>
        
        <div class="profile-card">
            <div class="profile-header">
                <img src="10A-1User-512.webp" alt="Doctor Profile Picture" class="profile-pic">
                <div class="profile-info">
                    <h1>Dr. <?php echo $full_name; ?></h1>
                    <p><?php echo $specialty; ?> Specialist</p>
                    <p>Medical License: #<?php echo $license_number; ?></p>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="profile-details">
                <div class="detail-card">
                    <h3>Basic Information</h3>
                    <div class="detail-item">
                        <span>Email:</span>
                        <span><?php echo $email; ?></span>
                    </div>
                    <div class="detail-item">
                        <span>Join Date:</span>
                        <span><?php echo $created_at; ?></span>
                    </div>
                    <div class="detail-item">
                        <span>Status:</span>
                        <span style="color: green;">Active</span>
                    </div>
                </div>

                <div class="detail-card">
                    <h3>Statistics</h3>
                    <div class="detail-item">
                        <span>Active Patients:</span>
                        <span>45</span>
                    </div>
                    <div class="detail-item">
                        <span>Upcoming Appointments:</span>
                        <span>8</span>
                    </div>
                    <!-- <div class="detail-item">
                        <span>Average Rating:</span>
                        <span>⭐ 4.9/5</span>
                    </div> -->
                </div>
            </div>

            <!-- Schedule Table -->
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Upcoming Appointments</h3>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Patient Name</th>
                        <th>Communication method</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $doctor_idd =  $_SESSION['user_id'];
                    include 'db_pages/db_connect.php';
                    $query = "SELECT * FROM consultations where doctor_id = $doctor_id";

                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                              
                            echo ' <tr>';
                            echo '     <td>'.$row["booking_time"].'</td>';
                            echo '     <td>'.$row["name"].'</td>';
                                if ($row["communication_type"] == 'chat')
                                echo '<td><a href="chat.php?consultation_id='.$row["id"].'&sender_type=doctor&sender_id='.$doctor_id.'" class="btn btn-success">'.$row["communication_type"].'</a></td>'; 
                                else
                                echo '     <td>'.$row["communication_type"].'</td>';
                            echo '     <td>'.$row["phone"].' </td>';
                            echo '     <td>Pending</td>';
                            echo ' </tr>';

                            // echo '<td><a href="chat.php?consultations_id='.$row["id"].&userType=doctor'" class="btn btn-success">Chat</a></td>'; 
                        }
                    } else {
                        echo "<tr><td scope='col'>No Patient found.</td></tr>";
                    }
                    

                    $conn->close();  
                ?>
                </tbody>
            </table>

      
        </div>
    </div>

    <!-- Same Footer -->
    <footer>
    </footer>
</body>
</html>