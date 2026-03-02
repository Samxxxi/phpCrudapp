<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Page</title>
</head>
<body>

<form id="registerForm">

    <label>Name</label>
    <input type="text" id="name" name="name" required placeholder="Enter your name"><br><br>

    <label>Email</label>
    <input type="email" id="email" name="email" required autocomplete="off" placeholder="Enter your email"><br><br>

    <label>Password</label>
    <input type="password" id="password" name="password" required placeholder="Enter your password"><br><br>

    <label>Role</label>
    <select id="role" name="role" required>
        <option value="">Select role</option>
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select><br><br>

    <button type="submit">Register</button>

</form>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;

    fetch('logic.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ name, email, password, role })
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if (data.message === 'User registered successfully') {
            window.location.href = 'login.php';
        }
    })
    .catch(error => console.error('Error:', error));
});
</script>

</body>
</html>