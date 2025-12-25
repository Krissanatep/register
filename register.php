<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบลงทะเบียนอบรม</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
        }
        .card{
            border-radius:20px;
            box-shadow:0 20px 40px rgba(0,0,0,.2);
        }
        .card-header{
            background: linear-gradient(135deg,#4facfe,#00f2fe);
            color:#fff;
            border-radius:20px 20px 0 0;
        }
        .btn-gradient{
            background: linear-gradient(135deg,#43e97b,#38f9d7);
            border:none;
            color:#000;
            font-weight:bold;
        }
        .btn-gradient:hover{
            opacity:0.9;
        }
        table thead{
            background:#4facfe;
            color:#fff;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card mb-5">
                <div class="card-header text-center">
                    <h3 class="mb-0">ฟอร์มลงทะเบียนอบรม</h3>
                </div>
                <div class="card-body p-4">

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">หัวข้ออบรม</label>
                            <select name="course" class="form-select">
                                <option value="AI สำหรับงานสำนักงาน">AI สำหรับงานสำนักงาน</option>
                                <option value="Excel สำหรับการทำงาน">Excel สำหรับการทำงาน</option>
                                <option value="การเขียนเว็บด้วย PHP">การเขียนเว็บด้วย PHP</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">อาหารที่ต้องการ</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="food[]" value="ปกติ">
                                <label class="form-check-label">ปกติ</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="food[]" value="มังสวิรัติ">
                                <label class="form-check-label">มังสวิรัติ</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="food[]" value="ฮาลาล">
                                <label class="form-check-label">ฮาลาล</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">รูปแบบการอบรม</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" value="Onsite" required>
                                <label class="form-check-label">Onsite</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" value="Online">
                                <label class="form-check-label">Online</label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-gradient btn-lg">
                                ลงทะเบียนอบรม
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

<?php
if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $type = $_POST['type'];

    $food = isset($_POST['food']) ? implode(",", $_POST['food']) : "ไม่ระบุ";
    $price = ($type == "Onsite") ? 1500 : 800;

    $data = "$fullname|$email|$course|$food|$type|$price\n";
    file_put_contents("register.txt", $data, FILE_APPEND);

    echo "
    <div class='alert alert-success text-center fw-bold'>
        ลงทะเบียนสำเร็จ ✔ ค่าลงทะเบียน ".number_format($price,2)." บาท
    </div>";
}
?>

<?php if (file_exists("register.txt")): ?>
    <div class="card">
        <div class="card-header text-center">
            <h4 class="mb-0">รายชื่อผู้ลงทะเบียนทั้งหมด</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ชื่อ</th>
                        <th>Email</th>
                        <th>หัวข้อ</th>
                        <th>อาหาร</th>
                        <th>รูปแบบ</th>
                        <th>ค่าลงทะเบียน</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $lines = file("register.txt");
                foreach ($lines as $line) {
                    list($n,$e,$c,$f,$t,$p) = explode("|", trim($line));
                    echo "
                    <tr>
                        <td>$n</td>
                        <td>$e</td>
                        <td>$c</td>
                        <td>$f</td>
                        <td>$t</td>
                        <td>".number_format($p,2)."</td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

</div>

</body>
</html>
