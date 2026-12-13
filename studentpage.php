<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = $_POST["std_name"];
$status = $_POST["statuss"];

$image = $_FILES["std_image"]["name"];
$tmp = $_FILES["std_image"]["tmp_name"];

if (!empty($image)) {

$imageName = time() . "_" . basename($image);
$path = "uploads/" . $imageName;

if (move_uploaded_file($tmp, $path)) {

$sql = "INSERT INTO student
(std_name, statuss, std_image)
VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sis", $name, $status, $imageName);

if ($stmt->execute()) {
$message = "تمت إضافة الطالب بنجاح";
}
} else {
$message = "حدث خطأ أثناء رفع الصورة";
}

} else {
$message = "الرجاء اختيار صورة الطالب";
}
}

$result = $conn->query("SELECT * FROM student ORDER BY std_id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>إدارة الطلاب</title>

<style>
body {
font-family: Arial;
background: #f0f2f5;
text-align: center;
}

.form {
background: white;
width: 350px;
margin: 30px auto;
padding: 20px;
border-radius: 12px;
}

input, select, button {
width: 90%;
padding: 10px;
margin: 8px;
}

button {
background: #087cf0;
color: white;
border: none;
cursor: pointer;
}

.container {
display: flex;
flex-wrap: wrap;
justify-content: center;
gap: 20px;
}

.card {
background: white;
width: 220px;
padding: 15px;
border-radius: 12px;
box-shadow: 0 2px 8px #aaa;
}

.card img {
width: 150px;
height: 150px;
object-fit: cover;
border-radius: 50%;
}

.success {
color: green;
}

.fail {
color: red;
}
</style>

</head>

<body>

<h1>نظام إدارة الطلاب</h1>

<div class="form">

<h2>إضافة طالب جديد</h2>

<p><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="std_image" accept="image/*" required>

<input type="text" name="std_name"
placeholder="اسم الطالب" required>

<select name="statuss">
<option value="1">ناجح</option>
<option value="0">راسب</option>
</select>

<button type="submit">إضافة الطالب</button>

</form>
</div>

<h2>قائمة الطلاب</h2>

<div class="container">

<?php while ($row = $result->fetch_assoc()) { ?>

<div class="card">

<img src="uploads/<?php echo htmlspecialchars($row['std_image']); ?>">

<h3>
<?php echo htmlspecialchars($row['std_name']); ?>
</h3>

<p class="<?php echo $row['statuss'] == 1 ? 'success' : 'fail'; ?>">

<?php
echo $row['statuss'] == 1 ? "ناجح" : "راسب";
?>

</p>
<a href="edit_student.php?id=<?php echo $row['std_id']; ?>">
تعديل البيانات
</a>
</div>

<?php } ?>

</div>

</body>
</html>