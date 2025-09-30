<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionMate - Patient Profile</title>
    <style>

        :root {
      --primary: #005b96;
      /* Dark blue for header and buttons */
      --primary-hover: rgba(0, 91, 150, 0.9);
      --secondary: #e0f7fa;
      /* Light blue background */
      --accent: #ffeb3b;
      /* Yellow for registration buttons */
      --accent-hover: rgba(255, 235, 59, 0.9);
      --teal: #207f89;
      /* Teal/greenish-blue for service titles */
      --white: #ffffff;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-300: #d1d5db;
      --gray-400: #9ca3af;
      --gray-500: #6b7280;
      --gray-600: #4b5563;
      --gray-700: #374151;
        }

        * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
        }

        body {
        min-height: 100vh;
        background-color: var(--secondary);
        /* Light blue background #e0f7fa */
        color: var(--gray-700);
        }
        header {
        background-color: var(--primary);
        /* Dark blue header #005b96 */
        padding: 1rem;
        position: sticky;
        top: 0;
        z-index: 10;
        color: var(--white);
        /* White text in header */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        }

        .logo {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--white);
        /* White text for logo */
        text-align: center;
        width: 100%;
        }

        .nav-menu {
        display: flex;
        justify-content: center;
        width: 100%;
        margin-top: 1rem;
        }

        .nav-list {
        display: flex;
        list-style: none;
        flex-wrap: wrap;
        justify-content: center;
        }

        .nav-item {
        margin: 0 0.8rem;
        }

        .nav-link {
        color: var(--white);
        text-decoration: none;
        font-size: 1rem;
        }
        .profile-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .profile-card {
            background: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            padding: 2rem;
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

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .appointment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .appointment-table th,
        .appointment-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }

        .appointment-table th {
            background-color: var(--primary);
            color: var(--white);
        }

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
    </style>
</head>
<body>
    <header>
        <div class="header-content">
          <div class="logo">VisionMate</div>
        </div>
        <div class="nav-menu">
          <ul class="nav-list">
            <li class="nav-item"><a href="patient-profile.php" class="nav-link">Profile</a></li>
            <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
            <li  class="nav-item"><a href="db_pages/logout.php" class="nav-link">Logout</a></li>
          </ul>
        </div>
      </header>

            <?php
                include 'db_pages/db_connect.php';

                $stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $patient = $result->fetch_assoc();
                    
                    $id = $patient['id'];
                    $username= $patient['username'];
                    $created_at = $patient['created_at'];
                } else{
                    echo "erorr";
                }
                $stmt->close();
                $conn->close();
            ?>
    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <img src="10A-1User-512.webp" alt="Patient Profile" class="profile-pic">
                <div class="profile-info">
                    <h1><?php echo $username; ?>                    </h1>
                    <p> ID: <?php echo $id; ?> </p>
                    <p>Member since:<?php echo $created_at; ?></p>
                </div>
            </div>
            <h3 style="color: var(--primary); margin-bottom: 1rem;"> Appointments</h3>
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>specialty</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                    $patientidd =  $_SESSION['user_id'];
                    include 'db_pages/db_connect.php';
                    $query = "SELECT * FROM consultations where user_id = $patientidd";

                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $datetime = new DateTime($row['booking_time']);

                            echo ' <tr>';
                            echo '     <td>' . $datetime->format('d/m/Y') .'</td>';
                            echo '     <td>'. $datetime->format('h:i A') .'</td>';
                            echo '     <td>'.$row["doctor"].' </td>';
                            echo '     <td>'.$row["specialty"].' </td>';
                            if ($row["communication_type"] == 'chat')
                                echo '<td><a href="chat.php?consultation_id='.$row["id"].'&sender_type=patient&sender_id='.$patientidd.'" class="btn btn-success">'.$row["communication_type"].'</a></td>'; 
                                else
                                echo '     <td>'.$row["communication_type"].'</td>';
                            echo ' </tr>';

                        }
                    } else {
                        echo "<tr><td scope='col'>No consultations found.</td></tr>";
                    }

                    $conn->close();  
                ?>

                </tbody>
            </table>

            <div class="btn-group">

                <a href="services.php" class="btn btn-primary">Services</a>
            </div>
        </div>
    </div>

 
</body>
</html>