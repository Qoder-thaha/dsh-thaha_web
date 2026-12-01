
<!DOCTYPE html>
<html>
<head>
    <title>Book Information</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="post">
    Book Number:
    <input type="number" name="book_no" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Edition:
    <input type="text" name="edition" required><br><br>

    Publisher:
    <input type="text" name="publisher" required><br><br>

    <input type="submit" name="submit" value="Save Book">
</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['submit'])) {

    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO book_details
    VALUES ('$book_no', '$title', '$edition', '$publisher')";

    if (mysqli_query($conn, $sql)) {
        echo "Book details saved successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<h2>Book Details</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Book Number</th>
    <th>Title</th>
    <th>Edition</th>
    <th>Publisher</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM book_details");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['book_no']."</td>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['edition']."</td>";
    echo "<td>".$row['publisher']."</td>";
    echo "</tr>";
}

mysqli_close($conn);

?>

</table>

</body>
</html>
