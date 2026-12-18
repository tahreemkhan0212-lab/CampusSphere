<?php
require_once 'config.php';

$newPassword = 'Tahreem123!';

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = db()->prepare(
    "UPDATE admins SET password_hash = ? WHERE username = 'admin'"
);

$stmt->execute([$hash]);

if ($stmt->rowCount() > 0) {
    echo "Admin password changed successfully!";
} else {
    echo "No admin account updated. Check username.";
}
?>