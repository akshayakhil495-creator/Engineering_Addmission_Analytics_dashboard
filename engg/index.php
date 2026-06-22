<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Engineering Application Form</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Engineering Admission Application Form</h2>

    <form action="submit.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Gender</label>
        <div class="radio-group">
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female"> Female
            <input type="radio" name="gender" value="Other"> Other
        </div>

        <label>Date of Birth</label>
        <input type="date" name="dob">

        <label>Address</label>
        <textarea name="address" rows="4"></textarea>

        <label>Engineering Branch</label>
        <select name="course">
            <option value="Computer Science">Computer Science</option>
            <option value="Mechanical">Mechanical</option>
            <option value="Civil">Civil</option>
            <option value="Electrical">Electrical</option>
            <option value="Electronics">Electronics</option>
        </select>

        <label>Qualification</label>
        <input type="text" name="qualification">

        <label>12th Percentage</label>
        <input type="number" step="0.01" name="percentage">

        <button type="submit">Submit Application</button>

    </form>
</div>

</body>
</html>