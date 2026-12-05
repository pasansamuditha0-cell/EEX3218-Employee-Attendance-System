<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

$message = "";

if (isset($_POST['save_att'])) {
    $emp_id   = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $att_date = mysqli_real_escape_string($conn, $_POST['att_date']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $in_time  = mysqli_real_escape_string($conn, $_POST['in_time']);
    $remarks  = mysqli_real_escape_string($conn, $_POST['remarks']);

    if ($status == "Absent" || empty($in_time)) {
        $in_time_sql = "NULL";
    } else {
        $in_time_sql = "'$in_time'";
    }

    $remarks_sql = empty($remarks) ? "NULL" : "'$remarks'";

    $sql = "INSERT INTO ATTENDANCE (Att_Date, Status, In_Time, Remarks, Emp_ID)
            VALUES ('$att_date', '$status', $in_time_sql, $remarks_sql, '$emp_id')";

    if (mysqli_query($conn, $sql)) {
        $message = "Attendance recorded successfully for Employee $emp_id on $att_date!";
    } else {
        $message = "Error recording attendance: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Daily Attendance - Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header-bar">
    <h1>Employee Attendance Management System</h1>
    <div>
        User: <b><?php echo $_SESSION['username']; ?></b> |
        <a href="logout.php" style="color: #ffccd5; font-weight: bold;">Logout</a>
    </div>
</div>

<div class="nav-menu">
    <a href="dashboard.php">Main Dashboard</a>
    <a href="manage_employees.php">Manage Employees (Add/Update/Delete)</a>
    <a href="mark_attendance.php">Mark Daily Attendance</a>
    <a href="attendance_report.php">Attendance Reports</a>
</div>

<div class="container">
    <h2>Mark Daily Employee Attendance</h2>

    <?php if ($message != "") { ?>
        <div class="msg-box"><?php echo $message; ?></div>
    <?php } ?>

    <form action="mark_attendance.php" method="POST">
        <div class="form-group">
            <label for="emp_id">Select Employee (Combo Box):</label>
            <select id="emp_id" name="emp_id" required>
                <option value="">-- Choose Employee --</option>
                <?php
                $emps = mysqli_query($conn, "SELECT Emp_ID, First_Name, Last_Name FROM EMPLOYEE ORDER BY Emp_ID ASC");
                while ($e = mysqli_fetch_assoc($emps)) {
                    echo "<option value='{$e['Emp_ID']}'>{$e['Emp_ID']} - {$e['First_Name']} {$e['Last_Name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="att_date">Attendance Date:</label>
            <input type="date" id="att_date" name="att_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group radio-group">
            <label>Attendance Status (Radio Button Group):</label>
            <label><input type="radio" name="status" value="Present" checked> Present</label>
            <label><input type="radio" name="status" value="Late"> Late</label>
            <label><input type="radio" name="status" value="Absent"> Absent</label>
        </div>

        <div class="form-group">
            <label for="in_time">Arrival / In-Time (Leave blank if Absent - stored as NULL):</label>
            <input type="time" id="in_time" name="in_time">
        </div>

        <div class="form-group">
            <label for="remarks">Remarks (Optional):</label>
            <input type="text" id="remarks" name="remarks" placeholder="e.g., On time, Traffic delay, Medical leave">
        </div>

        <button type="submit" name="save_att" class="btn btn-success">Save Attendance</button>
    </form>

    <h2 style="margin-top: 30px;">Recent Attendance Logs</h2>
    <table>
        <thead>
            <tr>
                <th>Att ID</th>
                <th>Date</th>
                <th>Emp ID</th>
                <th>Employee Name</th>
                <th>Status</th>
                <th>In-Time</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $logs = mysqli_query($conn, "SELECT ATTENDANCE.*, EMPLOYEE.First_Name, EMPLOYEE.Last_Name
                                         FROM ATTENDANCE
                                         INNER JOIN EMPLOYEE ON ATTENDANCE.Emp_ID = EMPLOYEE.Emp_ID
                                         ORDER BY ATTENDANCE.Att_Date DESC, ATTENDANCE.Att_ID DESC LIMIT 15");
            while ($r = mysqli_fetch_assoc($logs)) {
                $time_disp = ($r['In_Time'] === NULL) ? "<i>NULL (Not Applicable)</i>" : $r['In_Time'];
                $rem_disp  = ($r['Remarks'] === NULL) ? "-" : $r['Remarks'];
                echo "<tr>
                        <td>{$r['Att_ID']}</td>
                        <td>{$r['Att_Date']}</td>
                        <td>{$r['Emp_ID']}</td>
                        <td>{$r['First_Name']} {$r['Last_Name']}</td>
                        <td><b>{$r['Status']}</b></td>
                        <td>$time_disp</td>
                        <td>$rem_disp</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>