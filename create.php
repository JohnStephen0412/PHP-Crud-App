<?php
include 'db.php';

$name = "";
$email = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name === "" || $email === "") {
        $error = "All fields are required.";
    } else {
        $query = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error inserting: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; }
        input[type="text"], input[type="email"] {
            width: 100%; padding: 8px; margin: 8px 0;
        }
        button {
            padding: 8px 16px;
            background: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        a { text-decoration: none; color: #007bff; }
        .error { color: #dc3545; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>Create New User</h1>
<a href="index.php">← Back to list</a>

<?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <label>Name</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" required><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" required><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>