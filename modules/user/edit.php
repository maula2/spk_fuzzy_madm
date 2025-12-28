<?php
session_start();
include "../../config/database.php";

$id = $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_array($result);
mysqli_stmt_close($stmt);

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if (empty($_POST['password'])) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, role=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $username, $role, $id);
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, password=?, role=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $username, $hashedPassword, $role, $id);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: list.php");
}
?>

<h2>Edit User</h2>

<form method="POST">
    <label>Username :</label><br>
    <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br>   
    <label>Password (biarkan kosong jika tidak diubah) :</label><br>
    <input type="password" name="password"><br>
    <label>Role :</label><br>
    <select name="role" required>
        <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        <option value="manager" <?php if ($user['role'] == 'manager') echo 'selected'; ?>>Manager</option>
    </select><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>
