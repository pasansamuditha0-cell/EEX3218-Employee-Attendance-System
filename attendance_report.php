<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

$filter_dept = isset($_GET['dept_id']) ? mysqli_real_escape_string($conn, $_GET['dept_id']) : "";
$filter_emp  = isset($_GET['emp_id'])  ? mysqli_real_escape_string($conn, $_GET['emp_id'])  : "";

$where_clauses = [];
if ($filter_dept != "") {
    $where_clauses[] = "EMPLOYEE.Dept_ID = '$filter_dept'";
}
if ($filter_emp != "") {
    $where_clauses[] = "EMPLOYEE.Emp_ID = '$filter_emp'";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$sql = "SELECT ATTENDANCE.Att_ID, ATTENDANCE.Att_Date, ATTENDANCE.Status, ATTENDANCE.In_Time, ATTENDANCE.Remarks,
               EMPLOYEE.Emp_ID, EMPLOYEE.First_Name, EMPLOYEE.Last_Name,
               DEPARTMENT.Dept_Name
        FROM ATTENDANCE
        INNER JOIN EMPLOYEE ON ATTENDANCE.Emp_ID = EMPLOYEE.Emp_ID
        INNER JOIN DEPARTMENT ON EMPLOYEE.Dept_ID = DEPARTMENT.Dept_ID
        $where_sql
        ORDER BY ATTENDANCE.Att_Date DESC, EMPLOYEE.Emp_ID ASC";

$result = mysqli_query($conn, $sql);

$present_count = 0;
$late_count    = 0;
$absent_count  = 0;
$records       = [];

while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
    if ($row['Status'] == 'Present') $present_count++;
    elseif ($row['Status'] == 'Late') $late_count++;
    elseif ($row['Status'] == 'Absent') $absent_count++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Reports - Attendance System</title>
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
    <h2>Departmental & Individual Attendance Report</h2>

    <form action="attendance_report.php" method="GET" style="display: flex; gap: 15px; align-items: flex-end; margin-bottom: 20px;">
        <div style="flex: 1;">
            <label for="dept_id">Filter by Department:</label>
            <select id="dept_id" name="dept_id">
                <option value="">-- All Departments --</option>
                <?php
                $depts = mysqli_query($conn, "SELECT * FROM DEPARTMENT");
                while ($d = mysqli_fetch_assoc($depts)) {
                    $sel = ($filter_dept == $d['Dept_ID']) ? "selected" : "";
                    echo "<option value='{$d['Dept_ID']}' $sel>{$d['Dept_Name']}</option>";
                }
                ?>
            </select>
        </div>

        <div style="flex: 1;">
            <label for="emp_id">Filter by Employee:</label>
            <select id="emp_id" name="emp_id">
                <option value="">-- All Employees --</option>
                <?php
                $emps = mysqli_query($conn, "SELECT Emp_ID, First_Name, Last_Name FROM EMPLOYEE");
                while ($e = mysqli_fetch_assoc($emps)) {
                    $sel = ($filter_emp == $e['Emp_ID']) ? "selected" : "";
                    echo "<option value='{$e['Emp_ID']}' $sel>{$e['Emp_ID']} - {$e['First_Name']} {$e['Last_Name']}</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Generate Report</button>
            <a href="attendance_report.php" class="btn btn-warning">Reset</a>
        </div>
    </form>

    <div class="msg-box">
        <b>Attendance Pattern Summary:</b> &nbsp;
        Total Records: <b><?php echo count($records); ?></b> |
        Present: <b style="color: #2e7d32;"><?php echo $present_count; ?></b> |
        Late: <b style="color: #ed6c02;"><?php echo $late_count; ?></b> |
        Absent: <b style="color: #c62828;"><?php echo $absent_count; ?></b>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Emp ID</th>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Status</th>
                <th>In-Time</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($records) > 0) {
                foreach ($records as $r) {
                    $in_time = ($r['In_Time'] === NULL) ? "NULL" : $r['In_Time'];
                    $remarks = ($r['Remarks'] === NULL) ? "-" : $r['Remarks'];
                    echo "<tr>
                            <td>{$r['Att_Date']}</td>
                            <td>{$r['Emp_ID']}</td>
                            <td>{$r['First_Name']} {$r['Last_Name']}</td>
                            <td>{$r['Dept_Name']}</td>
                            <td><b>{$r['Status']}</b></td>
                            <td>$in_time</td>
                            <td>$remarks</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No attendance records found for the selected filter.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>