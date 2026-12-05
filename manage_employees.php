<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

$message = "";

// ADD NEW EMPLOYEE
if (isset($_POST['add_emp'])) {
    $emp_id     = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);
    $birth_date = mysqli_real_escape_string($conn, $_POST['birth_date']);
    $phone_no   = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $dept_id    = mysqli_real_escape_string($conn, $_POST['dept_id']);

    $sql = "INSERT INTO EMPLOYEE (Emp_ID, First_Name, Last_Name, Address, Birth_Date, Phone_No, Dept_ID)
            VALUES ('$emp_id', '$first_name', '$last_name', '$address', '$birth_date', '$phone_no', '$dept_id')";

    if (mysqli_query($conn, $sql)) {
        $message = "Employee ($emp_id) added successfully!";
    } else {
        $message = "Error adding employee: " . mysqli_error($conn);
    }
}

// UPDATE EXISTING EMPLOYEE
if (isset($_POST['update_emp'])) {
    $emp_id     = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);
    $birth_date = mysqli_real_escape_string($conn, $_POST['birth_date']);
    $phone_no   = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $dept_id    = mysqli_real_escape_string($conn, $_POST['dept_id']);

    $sql = "UPDATE EMPLOYEE SET
            First_Name = '$first_name',
            Last_Name  = '$last_name',
            Address    = '$address',
            Birth_Date = '$birth_date',
            Phone_No   = '$phone_no',
            Dept_ID    = '$dept_id'
            WHERE Emp_ID = '$emp_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Employee ($emp_id) updated successfully!";
    } else {
        $message = "Error updating employee: " . mysqli_error($conn);
    }
}

// DELETE EMPLOYEE
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM EMPLOYEE WHERE Emp_ID = '$delete_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Employee ($delete_id) deleted successfully!";
    } else {
        $message = "Error deleting employee: " . mysqli_error($conn);
    }
}

$edit_mode = false;
$edit_data = [
    'Emp_ID' => '', 'First_Name' => '', 'Last_Name' => '',
    'Address' => '', 'Birth_Date' => '', 'Phone_No' => '', 'Dept_ID' => ''
];

if (isset($_GET['edit_id'])) {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit_id']);
    $res = mysqli_query($conn, "SELECT * FROM EMPLOYEE WHERE Emp_ID = '$edit_id'");
    if (mysqli_num_rows($res) == 1) {
        $edit_mode = true;
        $edit_data = mysqli_fetch_assoc($res);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Employees - Attendance System</title>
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
    <h2><?php echo $edit_mode ? "Update Employee Details" : "Add New Employee"; ?></h2>

    <?php if ($message != "") { ?>
        <div class="msg-box"><?php echo $message; ?></div>
    <?php } ?>

    <form action="manage_employees.php" method="POST">
        <div class="form-group">
            <label for="emp_id">Employee ID (Primary Key):</label>
            <input type="text" id="emp_id" name="emp_id" value="<?php echo $edit_data['Emp_ID']; ?>"
                   <?php echo $edit_mode ? "readonly" : "required"; ?> placeholder="e.g., E1005">
        </div>

        <div class="form-group">
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo $edit_data['First_Name']; ?>" required>
        </div>

        <div class="form-group">
            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo $edit_data['Last_Name']; ?>" required>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" value="<?php echo $edit_data['Address']; ?>" required>
        </div>

        <div class="form-group">
            <label for="birth_date">Birth Date:</label>
            <input type="date" id="birth_date" name="birth_date" value="<?php echo $edit_data['Birth_Date']; ?>" required>
        </div>

        <div class="form-group">
            <label for="phone_no">Phone Number:</label>
            <input type="text" id="phone_no" name="phone_no" value="<?php echo $edit_data['Phone_No']; ?>" required>
        </div>

        <div class="form-group">
            <label for="dept_id">Department (Combo Box - Foreign Key):</label>
            <select id="dept_id" name="dept_id" required>
                <option value="">-- Select Department --</option>
                <?php
                $dept_query = mysqli_query($conn, "SELECT * FROM DEPARTMENT");
                while ($d = mysqli_fetch_assoc($dept_query)) {
                    $selected = ($edit_data['Dept_ID'] == $d['Dept_ID']) ? "selected" : "";
                    echo "<option value='{$d['Dept_ID']}' $selected>{$d['Dept_ID']} - {$d['Dept_Name']}</option>";
                }
                ?>
            </select>
        </div>

        <?php if ($edit_mode) { ?>
            <button type="submit" name="update_emp" class="btn btn-warning">Update Employee</button>
            <a href="manage_employees.php" class="btn btn-primary">Cancel</a>
        <?php } else { ?>
            <button type="submit" name="add_emp" class="btn btn-success">Add Employee</button>
        <?php } ?>
    </form>

    <h2 style="margin-top: 30px;">Registered Employees List</h2>
    <table>
        <thead>
            <tr>
                <th>Emp ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Birth Date</th>
                <th>Phone No</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $emp_list = mysqli_query($conn, "SELECT EMPLOYEE.*, DEPARTMENT.Dept_Name
                                             FROM EMPLOYEE
                                             INNER JOIN DEPARTMENT ON EMPLOYEE.Dept_ID = DEPARTMENT.Dept_ID
                                             ORDER BY EMPLOYEE.Emp_ID ASC");
            while ($row = mysqli_fetch_assoc($emp_list)) {
                echo "<tr>
                        <td>{$row['Emp_ID']}</td>
                        <td>{$row['First_Name']} {$row['Last_Name']}</td>
                        <td>{$row['Address']}</td>
                        <td>{$row['Birth_Date']}</td>
                        <td>{$row['Phone_No']}</td>
                        <td>{$row['Dept_Name']} ({$row['Dept_ID']})</td>
                        <td>
                            <a href='manage_employees.php?edit_id={$row['Emp_ID']}' class='btn btn-warning'>Edit</a>
                            <a href='manage_employees.php?delete_id={$row['Emp_ID']}' class='btn btn-danger'
                               onclick=\"return confirm('Are you sure you want to delete employee {$row['Emp_ID']}?');\">Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>