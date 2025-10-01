<?php
// Thông tin cá nhân
$name = "Minh Phước";
$title = "PHP Student / Future PHP Developer";
$phone = "0935172146";
$email = "minhphuoc2411@gmail.com";
$address = "Huế, Việt Nam";
$dob = "24/11/2004";

// Kỹ năng
$skills = [
  "PHP development",
  "MySQL database",
  "HTML/CSS",
];

// Education
$education = [
  "degree" => "Hue University of Sciences",
  "year"   => "2022 - 2026"
];

// Career Objective
$careerObjective = "Mong muốn trở thành lập trình viên PHP chuyên nghiệp, 
có thể tham gia phát triển các hệ thống web quy mô lớn, 
áp dụng các kỹ năng lập trình và kiến thức về cơ sở dữ liệu để mang lại giá trị cho doanh nghiệp 
và đồng thời trau dồi bản thân.";

// Projects
$projects = [
  [
    "name" => "Website Quản lý Sinh viên",
    "desc" => "Xây dựng bằng PHP & MySQL, cho phép quản lý thông tin sinh viên, lớp học và điểm số."
  ],
  [
    "name" => "Trang web bán hàng mini",
    "desc" => "Ứng dụng PHP và HTML/CSS để xây dựng website bán hàng cơ bản với giỏ hàng."
  ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CV - <?php echo $name; ?></title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #e0e0e0;
      display: flex;
      justify-content: center;
      padding: 30px;
    }
    .container {
      display: flex;
      width: 900px; 
      min-height: 150vh; 
      background: #fff;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      border-radius: 8px;
      overflow: hidden;
    }
    .sidebar {
      width: 30%;
      background: #0c1c35;
      color: #fff;
      padding: 20px;
    }
    .sidebar h3 {
      border-bottom: 1px solid #fff;
      padding-bottom: 5px;
    }
    .sidebar p, .sidebar li {
      font-size: 14px;
      margin: 6px 0;
    }
    .sidebar a {
      color: #87cefa;
      text-decoration: none;
    }
    .main {
      width: 70%;
      padding: 40px;
    }
    h1 {
      margin: 0;
      font-size: 28px;
    }
    h2 {
      border-bottom: 1px solid #000;
      margin-top: 25px;
      padding-bottom: 5px;
    }
    .info-label {
      font-size: 12px;
      color: #bbb;
    }
    .project {
      margin-bottom: 15px;
    }
    .project b {
      font-size: 15px;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Sidebar -->
  <div class="sidebar">
    <h3>Personal Info</h3>
    <p>📞 <?php echo $phone; ?></p>
    <p>📧 <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
    <p>📍 <?php echo $address; ?></p>
    <p class="info-label">Date of birth</p>
    <p><b><?php echo $dob; ?></b></p>

    <h3>Skills</h3>
    <ul>
      <?php foreach($skills as $skill): ?>
        <li>⭕ <?php echo $skill; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- Main -->
  <div class="main">
    <h1><?php echo $name; ?></h1>
    <p><i><?php echo $title; ?></i></p>

    <h2>Career Objective</h2>
    <p><?php echo $careerObjective; ?></p>

    <h2>Education</h2>
    <p><b><?php echo $education["degree"]; ?></b><br>
    <?php echo $education["year"]; ?></p>

    <h2>Projects</h2>
    <?php foreach($projects as $project): ?>
      <div class="project">
        <p><b><?php echo $project["name"]; ?></b></p>
        <p><?php echo $project["desc"]; ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>

</body>
</html>
