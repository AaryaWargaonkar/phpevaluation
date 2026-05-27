<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = $conn->prepare("select * from courses1 where id=?");
    $sql->bind_param("i", $id);
    $sql->execute();
    $user = $sql->get_result()->fetch_assoc();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $coursename = $_POST['coursename'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
    $sql = $conn->prepare("update courses1 set coursename=?,image=?,description=?,duration=? where id=?");
    $sql->bind_param("sssi", $coursename, $image, $description,$duration ,$id);
    if ($sql->execute()) {
        header("Location:viewcourse.php");
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Edit course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div class="container col-6 shadow p-3 mt-5">

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">

                <label class="form-label">Coursename</label>

                <input type="text" class="form-control" name="coursename" value="<?= $user['coursename'] ?>">

            </div>

            <div class="mb-3">

                <label class="form-label">Choose New Image</label>

                <input type="file" class="form-control" name="image">

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea class="form-control" name="description" rows="5"><?= $user['description'] ?></textarea>

            </div>
            <div class="mb-3">

                <label class="form-label">Duration</label>

                <textarea class="form-control" name="duration" rows="5"><?= $user['duration'] ?></textarea>

            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

</body>

</html>