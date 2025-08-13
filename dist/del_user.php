<?php
$username = $_GET['username'];
require '../connect.php';
$sql = "DELETE FROM nr2s WHERE username='$username'";
$result = $con->query($sql);
if ($result) {
  echo "<script>alert('User successfully deleted ✅')</script>";
} else {
  echo "<script>window.location.href='index.php?page=user_list'</script>";
}
?>
