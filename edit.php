<?php
include 'db.php';

$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($res);

$marksArr = json_decode($data['marks'], true);

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $roll = $_POST['roll'];

    $marks = json_encode([
        'tamil' => $_POST['tamil'],
        'english' => $_POST['english'],
        'maths' => $_POST['maths'],
        'science' => $_POST['science'],
        'social' => $_POST['social'],
    ]);

    $sql = "UPDATE students SET 
            name='$name',
            roll_no='$roll',
            marks='$marks'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Update Failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-lg rounded-lg w-full max-w-md p-6">
    <h2 class="text-2xl font-bold text-center mb-6">Edit Student</h2>

    <form method="post" class="space-y-4">

        <div>
            <label>Name</label>
            <input type="text" name="name" value="<?= $data['name'] ?>"
                class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label>Roll No</label>
            <input type="text" name="roll" value="<?= $data['roll_no'] ?>"
                class="w-full border rounded px-3 py-2">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Tamil</label>
                <input type="number" id="tamil" name="tamil" value="<?= $marksArr['tamil'] ?>" class="mark w-full border px-2 py-1">
            </div>

            <div>
                <label>English</label>
                <input type="number" id="english" name="english" value="<?= $marksArr['english'] ?>" class="mark w-full border px-2 py-1">
            </div>

            <div>
                <label>Maths</label>
                <input type="number" id="maths" name="maths" value="<?= $marksArr['maths'] ?>" class="mark w-full border px-2 py-1">
            </div>

            <div>
                <label>Science</label>
                <input type="number" id="science" name="science" value="<?= $marksArr['science'] ?>" class="mark w-full border px-2 py-1">
            </div>

            <div class="col-span-2">
                <label>Social</label>
                <input type="number" id="social" name="social" value="<?= $marksArr['social'] ?>" class="mark w-full border px-2 py-1">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Total</label>
                <input type="text" id="total" readonly class="w-full border px-2 py-1 bg-gray-100">
            </div>
            <div>
                <label>Average</label>
                <input type="text" id="average" readonly class="w-full border px-2 py-1 bg-gray-100">
            </div>
        </div>

        <button name="update" class="w-full bg-blue-600 text-white py-2 rounded">
            Update Student
        </button>

        <a href="index.php" class="block text-center text-gray-500 mt-2">Back</a>
    </form>
</div>

<script>
function calculate() {
    let tamil = parseFloat(document.getElementById('tamil').value) || 0;
    let english = parseFloat(document.getElementById('english').value) || 0;
    let maths = parseFloat(document.getElementById('maths').value) || 0;
    let science = parseFloat(document.getElementById('science').value) || 0;
    let social = parseFloat(document.getElementById('social').value) || 0;

    let total = tamil + english + maths + science + social;
    let average = total / 5;

    document.getElementById('total').value = total;
    document.getElementById('average').value = average.toFixed(2);
}

document.querySelectorAll('.mark').forEach(input => {
    input.addEventListener('input', calculate);
});
calculate();
</script>

</body>
</html>
