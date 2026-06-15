<?php
// database connection
$conn = new mysqli("localhost", "root", "", "studentdb");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $gender       = $_POST['gender'];
    $email        = $_POST['email'];
    $phone        = $_POST['phone'];
    $dob          = $_POST['dob'];
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $department   = $_POST['department'];
    $course       = $_POST['course'];
    $address      = $_POST['address'];

    $sql = "INSERT INTO students (student_name, gender, email, phone, dob, password, department, course, address)
            VALUES ('$student_name', '$gender', '$email', '$phone', '$dob', '$password', '$department', '$course', '$address')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student Registered Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <style>
        body {
            background: #87CEFA;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 500px;
            margin: 25px auto;
            background: #fffacd;
            padding: 30px;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
            color: #000;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            border: 1px solid #aaa;
            border-radius: 5px;
        }
        .gender, .dept {
            margin-top: 5px;
        }
        .gender input, .dept input {
            width: auto;
        }
        button {
            margin-top: 15px;
            width: 100%;
            background: #333;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
        }
        button:hover {
            background: #000;
        }
    </style>
    <script>
        function updateCourses() {
            let dept = document.querySelector('input[name="department"]:checked');
            let courseSelect = document.getElementById("course");

            // clear existing options
            courseSelect.innerHTML = "<option value=''>Select Current Course</option>";

            if (!dept) return;

            let courses = [];

            if (dept.value === "IT") {
                courses = ["Java", "Python", "React"];
            } else if (dept.value === "Business") {
                courses = ["Business101", "Critical Thinking", "Entrepreneurship"];
            } else if (dept.value === "CSE") {
                courses = ["C Programming", "Data Structures", "Algorithms"];
            } else if (dept.value === "ECE") {
                courses = ["Digital Electronics", "VLSI Design", "Embedded Systems"];
            } else if (dept.value === "Civil") {
                courses = ["Structural Engineering", "Surveying", "Construction"];
            } else if (dept.value === "Mech") {
                courses = ["Thermodynamics", "Automobile Engg", "Manufacturing"];
            }

            courses.forEach(course => {
                let opt = document.createElement("option");
                opt.value = course;
                opt.text = course;
                courseSelect.appendChild(opt);
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Student Registration Form</h2>
        <form method="post" action="">
            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Gender</label>
            <div class="gender">
                <input type="radio" name="gender" value="Male" required> Male
                <input type="radio" name="gender" value="Female" required> Female
            </div>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Department</label>
            <div class="dept">
                <input type="radio" name="department" value="CSE" onclick="updateCourses()" required> CSE
                <input type="radio" name="department" value="IT" onclick="updateCourses()"> IT
                <input type="radio" name="department" value="ECE" onclick="updateCourses()"> ECE
                <input type="radio" name="department" value="Civil" onclick="updateCourses()"> Civil
                <input type="radio" name="department" value="Mech" onclick="updateCourses()"> Mech
                <input type="radio" name="department" value="Business" onclick="updateCourses()"> Business
            </div>

            <label>Course</label>
            <select name="course" id="course" required>
                <option value="">Select Current Course</option>
            </select>

            <label>Address</label>
            <textarea name="address" rows="3" required></textarea>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
