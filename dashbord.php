<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionMate - Eye Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #005b96;
            --primary-hover: rgba(0, 91, 150, 0.9);
            --secondary: #e0f7fa;
            --accent: #ffeb3b;
            --accent-hover: rgba(255, 235, 59, 0.9);
            --white: #ffffff;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --destructive: #ef4444;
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
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Header */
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

        nav a, nav button {
            color: var(--white);
            text-decoration: none;
            transition: color 0.2s;
        }

        nav a:hover , nav button{
            color: var(--accent);
        }

        /* Main Content */
        main {
            padding: 3rem 1rem;
        }


        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            border-bottom: 1px solid var(--gray-200);
        }

        .tab-trigger {
            background: none;
            border: none;
            padding: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-trigger.active {
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
        }

        .tab-content {
            padding: 2rem 1.5rem;
            display: none;
        }

        .tab-content.active {
            display: block;
        }


        .btn {
            display: block;
            width: 100%;
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 0.75rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--primary);
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
        }

        .btn-outline:hover {
            background-color: var(--gray-200);
        }

        /* Info Card */
        .info-card {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .info-card h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .features-list {
            list-style: none;
            color: var(--gray-600);
        }

        .features-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            gap: 0.5rem;
        }

        /* Footer */
        footer {
            background-color: var(--white);
            border-top: 1px solid var(--gray-200);
            margin-top: 3rem;
            padding: 1rem;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary);
            font-weight: 600;
        }

        .copyright {
            font-size: 0.875rem;
            color: var(--gray-500);
        }

        @media (min-width: 768px) {
            .footer-content {
                flex-direction: row;
            }
        }


        /* my style */
        .tables {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 1px 12px rgba(0, 0, 0, 0.1);
        }

        .tables th,
        .tables td {
            padding: 15px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }

        .tables th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
        }

        .tables tr:hover {
            background-color: #f5f5f5;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-suspend {
            background-color: #ffc107;
            color: #000;
        }

        .btn-suspend:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        @media (max-width: 768px) {
            .container {
                overflow-x: auto;
            }
        }

           /* تنسيق التبويبات */
           .nav-tabs {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .nav-item {
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            /* background: #f0f0f0; */
            transition: all 0.3s;
        }

        .nav-item.active {
            background: #007bff;
            color: white;
        }

        .table-container {
            display: none;
        }

        .table-container.active {
            display: block;
        }
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .admin-card {
            background: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .admin-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary);
        }

        .admin-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }

        .admin-info h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .stat-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        .activity-table th,
        .activity-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }
        .activity-table th {
            background-color: var(--primary);
            color: var(--white);
        }
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        .admin-btn {
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            background: var(--primary);
            color: var(--white);
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }
        .admin-btn:hover {
            background: var(--primary-hover);
        }
    </style>
</head>

<body>
    <!-- Header -->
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
                    <li><a class="nav-item active" onclick="showTable('profile-admin')" id="profile-nav">Profile</a></li>
                    <li><a class="nav-item" onclick="showTable('patient-table')" id="patient-nav">Patient Management</a></li>
                    <li><a class="nav-item" onclick="showTable('doctor-table')"  id="doctor-nav">Doctor Management</a></li>
                    <li><a class="nav-item" onclick="showTable('admin-table')" id="admin-nav">Administrator Management</a></li>
                    <li><a href="db_pages/logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <!-- Main Content -->
    <main>
        <div class="container">
            <!-- profile -->
             
            <?php
                        include 'db_pages/db_connect.php';

                        $stmt = $conn->prepare("SELECT id, username, created_at FROM admin WHERE id = ?");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows === 1) {
                            $admin = $result->fetch_assoc();
                            
                            $admin_id = $admin['id'];
                            $admin_name = htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8');
                            $admin_created_at = $admin['created_at'];
                        } else {
                            throw new Exception("Admin account not found");
                        }
                    $stmt->close();
                    $conn->close();
            ?>
            <div id="profile-admin" class="admin-container table-container active">
                <div class="admin-card">
                    <div class="admin-header">
                        <img src="10A-1User-512.webp" alt="Admin Profile" class="admin-avatar">
                        <div class="admin-info">
                            <h1>Welcome <?php echo $admin_name; ?></h1>
                            <p>System Administrator</p>
                            <p>Careated at: <?php echo $admin_created_at; ?></p>
                        </div>
                    </div>

                    <div class="stats-grid">
                    <?php
                        include 'db_pages/db_connect.php';
                        // استعلام عدد المرضى
                        $result = $conn->query("SELECT COUNT(*) FROM patients");
                        $totalPatients = $result->fetch_row()[0];
                        // استعلام عدد الأطباء
                        $result = $conn->query("SELECT COUNT(*) FROM doctors");
                        $totalDoctors = $result->fetch_row()[0];
                        // استعلام عدد المواعيد
                        $result = $conn->query("SELECT COUNT(*) FROM appointments");
                        $totalAppointments = $result->fetch_row()[0];
                        ?>
                        <div class="stat-card">
                            <h3>Platform Statistics</h3>
                            <div class="stat-item">
                                <span>Total Patients:</span>
                                <span><?php echo $totalPatients ; ?></span>
                            </div>
                            <div class="stat-item">
                                <span>Active Doctors:</span>
                                <span><?php echo $totalDoctors ; ?></span>
                            </div>
                            <div class="stat-item">
                                <span>Today's Appointments:</span>
                                <span><?php echo $totalAppointments ; ?></span>
                            </div>
                        </div>

                        <div class="stat-card">
                            <h3>System Health</h3>
                            <div class="stat-item">
                                <span>Server Status:</span>
                                <span style="color: green;">Online</span>
                            </div>
                            <div class="stat-item">
                                <span>Storage Usage:</span>
                                <span>65%</span>
                            </div>
                            <div class="stat-item">
                                <span>Last Backup:</span>
                                <span>2025-03-19</span>
                            </div>
                        </div>
                    </div>

                    <div class="admin-actions">
                        <button class="admin-btn" onclick="showTable('patient-table')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            Show Patient
                        </button>
                        
                        <button class="admin-btn" onclick="showTable('doctor-table')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Show Doctors
                        </button>

                        <button class="admin-btn" onclick="showTable('admin-table')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                            Show Administrator
                        </button>
    
                    </div>
                </div>
            </div>
            <!-- Users table-->
            <div id="patient-table" class="table-container">
                <table class="users-table tables">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User Name</th>
                            <th>Creation date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM patients";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '    <td> '.$row["id"].'</td>';
                                        echo '    <td>'.$row["username"].'</td>';
                                        echo '    <td>'.$row["created_at"].'</td>';

                                            if($row["status"]== 1)
                                                echo '    <td>Stop</td>';
                                            else
                                                echo '    <td>Active</td>';

                                        echo '    <td>';
                                        echo '        <div class="action-buttons">';

                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=stop&role=patient"  class="btn btn-suspend"><i class="fas fa-lock"></i>Stop</a>';
                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=delete&role=patient"  class="btn btn-delete"> <i class="fas fa-trash"></i>Delete</a>';
                                        echo '        </div>';
                                        echo '    </td>';
                                        echo '</tr>';


                                    }
                                } else {
                                    echo "<tr><td scope='col'>No patient found.</td></tr>";
                                }

                                $conn->close();  


                     ?>
     
                    </tbody>
                </table>

            </div>
            <!-- doctors table-->
            <div id="doctor-table" class="table-container">
                <table class="doctors-table tables">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email </th>
                            <th>License number</th>
                            <th>Specialty</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM doctors";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '    <td> '.$row["id"].'</td>';
                                        echo '    <td>'.$row["full_name"].'</td>';
                                        echo '    <td>'.$row["email"].'</td>';
                                        echo '    <td>'.$row["license_number"].'</td>';
                                        echo '    <td>'.$row["specialty"].'</td>';
                                            if($row["status"]== 1)
                                                echo '    <td>Stop</td>';
                                            else
                                                echo '    <td>Active</td>';
                                        echo '    <td>';
                                        echo '        <div class="action-buttons">';
                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=stop&role=doctor"  class="btn btn-suspend"><i class="fas fa-lock"></i>Stop</a>';
                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=delete&role=doctor"  class="btn btn-delete"> <i class="fas fa-trash"></i>Delete</a>';
                                        echo '        </div>';
                                        echo '    </td>';
                                        echo '</tr>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                        ?>

     
                    </tbody>
                </table>

            </div>
            <!-- admin table-->
            <div id="admin-table" class="table-container">
                <table class="admin-table tables">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User Name</th>
                            <th>Creation date</th>
                            <th>role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                                include 'db_pages/db_connect.php';
                                $query = "SELECT * FROM admin";

                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '    <td> '.$row["id"].'</td>';
                                        echo '    <td>'.$row["username"].'</td>';
                                        echo '    <td>'.$row["created_at"].'</td>';
                                        echo '    <td>Admin</td>';
                                                    if($row["status"]== 1)
                                                        echo '    <td>Stop</td>';
                                                    else
                                                        echo '    <td>Active</td>';
                                        echo '    <td>';
                                        echo '        <div class="action-buttons">';
                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=stop&role=admin" class="btn btn-suspend"><i class="fas fa-lock"></i>Stop</a>';
                                        echo '            <a href="db_pages/process.php?id='.$row["id"].'&process=delete&role=admin" class="btn btn-delete"> <i class="fas fa-trash"></i>Delete</a>';
                                        echo '        </div>';
                                        echo '    </td>';
                                        echo '</tr>';

                                    }
                                } else {
                                    echo "<tr><td scope='col'>No doctor found.</td></tr>";
                                }

                                $conn->close();  
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <div class="footer-logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                    <path
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                    </path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span>VisionMate</span>
            </div>
            <div class="copyright">
                &copy; 2025 VisionMate. All rights reserved.
            </div>
        </div>
    </footer>
    <script>
    function showTable(tableId) {
            // إزالة الفعالية من جميع التبويبات
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });

            // إخفاء جميع الجداول
            document.querySelectorAll('.table-container').forEach(table => {
                table.classList.remove('active');
            });

            // إضافة الفعالية للتبويب المحدد
            event.target.closest('.nav-item').classList.add('active');

            // عرض الجدول المطلوب
            document.getElementById(tableId).classList.add('active');
    }

    </script>
</body>

</html>