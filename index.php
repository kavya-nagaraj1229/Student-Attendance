<?php
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/vendor/autoload.php";
use Dompdf\Dompdf;

if (isset($_GET['export']) && $_GET['export'] == "pdf") {

    $html = "<h2 style='text-align:center;'>Student Mark List</h2>
    <table border='1' width='100%' cellspacing='0' cellpadding='5'>
    <tr>
        <th>ID</th><th>Name</th><th>Roll</th>
        <th>Tamil</th><th>English</th><th>Maths</th>
        <th>Science</th><th>Social</th>
        <th>Total</th><th>Average</th>
    </tr>";

    $result = mysqli_query($conn, "SELECT * FROM students");
    while ($row = mysqli_fetch_assoc($result)) {
        $marks = json_decode($row['marks'], true);
        $total = array_sum($marks);
        $avg = round($total / count($marks), 2);

        $html .= "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['roll_no']}</td>
            <td>{$marks['tamil']}</td>
            <td>{$marks['english']}</td>
            <td>{$marks['maths']}</td>
            <td>{$marks['science']}</td>
            <td>{$marks['social']}</td>
            <td>$total</td>
            <td>$avg</td>
        </tr>";
    }

    $html .= "</table>";

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();
    $dompdf->stream("students.pdf", ["Attachment" => true]);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Mark List</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

<div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-6">

<h2 class="text-3xl font-bold text-center mb-6">Student Mark List</h2>

<div class="flex justify-center gap-4 mb-4">
    <a href="add.php" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Student</a>
    <a href="?export=pdf" class="bg-red-600 text-white px-4 py-2 rounded">Download PDF</a>
  
</div>
<table class="min-w-full border border-gray-300 text-center text-m">
<thead class="bg-blue-600 text-white">
<tr>
    <th class="px-3 py-2 border">ID</th>
    <th class="px-3 py-2 border">Name</th>
    <th class="px-3 py-2 border">Roll</th>
    <th class="px-3 py-2 border">Tamil</th>
    <th class="px-3 py-2 border">English</th>
    <th class="px-3 py-2 border">Maths</th>
    <th class="px-3 py-2 border">Science</th>
    <th class="px-3 py-2 border">Social</th>
    <th class="px-3 py-2 border">Total</th>
    <th class="px-3 py-2 border">Average</th>
    <th class="px-3 py-2 border">Action</th>
</tr>
</thead>

<tbody class="bg-white">
<?php
$result = mysqli_query($conn, "SELECT * FROM students");
while ($row = mysqli_fetch_assoc($result)) {
    $marks = json_decode($row['marks'], true);
    $total = array_sum($marks);
    $avg = round($total / count($marks), 2);

    echo "<tr class='border hover:bg-gray-100'>
        <td class='px-3 py-2 border'>{$row['id']}</td>
        <td class='px-3 py-2 border'>{$row['name']}</td>
        <td class='px-3 py-2 border'>{$row['roll_no']}</td>
        <td class='px-3 py-2 border'>{$marks['tamil']}</td>
        <td class='px-3 py-2 border'>{$marks['english']}</td>
        <td class='px-3 py-2 border'>{$marks['maths']}</td>
        <td class='px-3 py-2 border'>{$marks['science']}</td>
        <td class='px-3 py-2 border'>{$marks['social']}</td>
        <td class='px-3 py-2 border font-bold text-blue-600'>$total</td>
        <td class='px-3 py-2 border font-bold text-green-600'>$avg</td>
        <td class='px-3 py-2 border space-x-1'>
            <a href='edit.php?id={$row['id']}' class='bg-yellow-500 text-white px-2 py-1 rounded text-m'>Edit</a>
            <a href='delete.php?id={$row['id']}' class='bg-red-600 text-white px-2 py-1 rounded text-m'>Delete</a>
        </td>
    </tr>";
}
?>
</tbody>
</table>


</div>
</body>
</html>
