<?php
include "db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM student WHERE std_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (isset($_POST['update'])) {

$name = $_POST['std_name'];
$status = $_POST['statuss'];

if (!empty($_FILES['std_image']['name'])) {

$image = time() . "_" . basename($_FILES['std_image']['name']);
$path = "uploads/" . $image;

if (move_uploaded_file($_FILES['std_image']['tmp_name'], $path)) {

$stmt = $conn->prepare(
"UPDATE student SET std_name=?, statuss=?, std_image=? WHERE std_id=?"
);

$stmt->bind_param("sisi", $name, $status, $image, $id);
}

} else {

$stmt = $conn->prepare(
"UPDATE student SET std_name=?, statuss=? WHERE std_id=?"
);

$stmt->bind_param("sii", $name, $status, $id);
}

$stmt->execute();

header("Location: studentpage.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تعديل بيانات الطالب</title>
</head>
<body>

<h2>تعديل بيانات الطالب</h2>

<form method="POST" enctype="multipart/form-data">

<p>الصورة الحالية:</p>

<img src="uploads/<?php echo htmlspecialchars($student['std_image']); ?>"
width="120">

<p>تغيير الصورة:</p>
<input type="file" name="std_image" accept="image/*">

<p>اسم الطالب:</p>
<input type="text" name="std_name"
value="<?php echo htmlspecialchars($student['std_name']); ?>"
required>

<p>حالة الطالب:</p>

<select name="statuss">
<option value="1" <?php if($student['statuss']==1) echo "selected"; ?>>
ناجح
</option>

<option value="0" <?php if($student['statuss']==0) echo "selected"; ?>>
راسب
</option>
</select>

<br><br>

<button type="submit" name="update">حفظ التعديلات</button>

</form>

</body>
</html>