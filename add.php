<?php
include 'db.php';


if(isset($_POST['submit'])){
    


    $name = $_POST['name'];
    $roll = $_POST['roll'];

    $marks = json_encode([
        'tamil' => $_POST['tamil'],
        'english' => $_POST['english'],
        'maths' => $_POST['maths'],
        'science' => $_POST['science'],
        'social' => $_POST['social']
    ]);

    $sql = "INSERT INTO students (name, roll_no, marks) VALUES ('$name', '$roll', '$marks')";

    if(mysqli_query($conn,$sql)){
        header("Location: index.php");
        exit;
    } else {
        echo "Insert Failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-lg rounded-lg w-full max-w-md p-6">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Add Student
    </h2>

    <form method="post" class="space-y-4">

        <div>
            <label>Name</label>
            <input type="text" name="name" required class="w-full border px-3 py-2">
        </div>

        <div>
            <label>Roll No</label>
            <input type="text" name="roll" required class="w-full border px-3 py-2">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
             <label>Tamil</label>
            <input type="number" name="tamil" id="tamil" placeholder="Tamil" required class="border px-2 py-1 mark">
            </div>
             <div>
                <label>English</label>
            <input type="number" name="english" id="english" placeholder="English" required class="border px-2 py-1 mark">
            </div>
            <div>
                <label>Maths</label>
            <input type="number" name="maths" id="maths" placeholder="Maths" required class="border px-2 py-1 mark">
            </div>
            <div>
                <label>Science</label>
            <input type="number" name="science" id="science" placeholder="Science" required class="border px-2 py-1 mark">
         </div>
         <div>
            <label>Social</label>
            <input type="number" name="social" id="social" placeholder="Social" required class="border px-2 py-1 mark col-span-2">
        </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
               <label>Total</label> 
            <input type="text" id="total" placeholder="Total" readonly class="border px-2 py-1 bg-gray-100">
            </div>
            <div>
                <label>Average</label>
            <input type="text" id="average" placeholder="Average" readonly class="border px-2 py-1 bg-gray-100">
        </div>
</div>
           

        <button name="submit" class="w-full bg-green-600 text-white py-2 rounded">
            Save Student
        </button>

        <a href="index.php" class="block text-center text-gray-500"> Back</a>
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
</script>

</body>
</html>
