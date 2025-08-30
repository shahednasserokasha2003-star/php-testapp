<?php

 // اسم الملف الي يتم تخزين بيانات الطلاب فيه 
// بضل محفوظةالبيانات بعد ما نعمل تحديث. للصفحة
$file = "students.json";

$students = file_exists($file) ? json_decode(file_get_contents($file), true) : [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali',   'stdEmail' => 'ahmed@gmail.com',  'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com',   'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com',  'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'saidali@gmail.com',   'stdGAP' => 98.2],
    ['stdNo' => '50055', 'stdName' => 'Mohammed Ahmed','stdEmail' => 'Mohammed@gmail.com',   'stdGAP' => 65.4],
];

//نضيف او نحذف طالب على الفورم
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['action']) && $_POST['action'] == 'add'){
 // نضيف طالب جديد
        $students[] = [
            'stdNo'   => $_POST['stdNo'],
            'stdName' => $_POST['stdName'],
            'stdEmail'=> $_POST['stdEmail'],
            'stdGAP'  => $_POST['stdGAP']
        ];
    } elseif(isset($_POST['action']) && $_POST['action'] == 'delete'){
 // حذف طالب
        $stdNoToDelete = $_POST['stdNo'];
        foreach($students as $key => $s){
            if($s['stdNo'] == $stdNoToDelete){
                unset($students[$key]);
                break;
            }
        }
        
    }


// حفظ البيانات بعد الإضافة أو الحذف
    file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}



// فلترة الطلاب للبحث
$searchName = isset($_GET['searchName']) ? trim($_GET['searchName']) : '';
if($searchName != ''){
    $filteredStudents = array_filter($students, function($s) use($searchName){
        return stripos($s['stdName'], $searchName) !== false;
    });
} else {
    $filteredStudents = $students;
}
?>






<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title>Technology students 📚 </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #6f42c1, #804eddff); color: #fff; font-family: "Tajawal", sans-serif; }
    .table thead { background:#5a189a; color:#fff; }
    .card { border-radius: 1rem; box-shadow:0 8px 25px rgba(0,0,0,0.3); }
    .btn-wow { background:#ff6b6b; color:#fff; font-weight:bold; }
    .btn-wow:hover { background:#ff4d4d; }
    .btn-del { background:#ff3b3b; color:#fff; }
    .btn-del:hover { background:#e60000; }
  </style>
</head>
<body>

<div class="container py-5">


  <h1 class="text-center mb-4"> 👨🏻‍💻 IT Student spreadsheet </h1>



    <!-- البحث عن اسم الطالب -->
  <div class="card p-3 mb-4">
    <form method="get" class="row g-3 align-items-center">
      <div class="col-md-9">
        <input type="text" name="searchName" class="form-control" placeholder="search for student name..." value="<?= htmlspecialchars($searchName) ?>">
      </div>
      <div class="col-md-3">
        <button class="btn btn-wow w-100"> 🔍 Search</button>
      </div>
    </form>
  </div>





 <div class="card p-3 mb-4">
    <table class="table table-hover text-center align-middle mb-0">
      <thead>
        <tr>
          <th>Student number</th>
          <th>Name</th>
          <th>e-mail</th>
          <th>Average</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        <?php if(count($filteredStudents) > 0): ?>
          <?php foreach($filteredStudents as $s): ?>
          <tr>
            <td><?= $s['stdNo'] ?></td>
            <td><?= $s['stdName'] ?></td>
            <td><?= $s['stdEmail'] ?></td>
            <td>
              <span class="badge bg-<?= ($s['stdGAP']>=85?'success':($s['stdGAP']>=70?'warning text-dark':'danger')) ?>">
                <?= $s['stdGAP'] ?>
              </span>
            </td>
            <td>
              <form method="post" style="margin:0;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="stdNo" value="<?= $s['stdNo'] ?>">
                <button class="btn btn-del btn-sm">🗑</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-warning fw-bold">❌ No student with this name.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>


  

  <div class="card p-4">
    <h4 class="text-center mb-3">➕ Add a new student </h4>
    <form method="post" class="row g-3">
      <input type="hidden" name="action" value="add">
      <div class="col-md-6"><input type="text" name="stdNo" class="form-control" placeholder="Student number" required></div>
      <div class="col-md-6"><input type="text" name="stdName" class="form-control" placeholder="Name" required></div>
      <div class="col-md-6"><input type="email" name="stdEmail" class="form-control" placeholder="e-mail" required></div>
      <div class="col-md-6"><input type="number" step="0.1" name="stdGAP" class="form-control" placeholder="Average" required></div>
      <div class="col-12"><button class="btn btn-wow w-100"> add✔️ </button></div>
    </form>
  </div>
</div>

</body>
</html>
