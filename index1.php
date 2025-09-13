<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <form action="display.php" method="post">
        <div class="mb-3">
            <label>ชื่อ</label>
            <input type="text" name="fname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>นามสกุล</label>
            <input type="text" name="lname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ชั้น</label>
            <input type="text" name="class" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>เลขที่</label>
            <input type="number" name="number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>แผนการเรียน</label>
            <select name="program" class="form-select" required>
                <option value="เทคโนโลยีวิศวกรรมศาสตร์">เทคโนโลยี</option>
                <option value="ศิลปศาสตร์">วิศวกรรมศาสตร์</option>
                <option value="ภาษาอังกฤษ">สถาปัตยกรรม</option>
                <option value="สถาปัตยกรรม">สาธารณะสุขส</option>
            </select>
        </div>
        <div class="mb-3">
            <label>เพศ:</label><br>
            <input type="radio" > ชาย
            <input type="radio" > หญิง
        </div>
        <button type="submit" class="btn btn-primary">ตกลง</button>
    </form>
</body>
</html>