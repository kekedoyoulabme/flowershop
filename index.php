<?php
include 'db.php';

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM flowers WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM flowers";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flower Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>🌸 Flower Shop</h1>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search flowers..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <div class="container">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="images/<?php echo $row['image']; ?>" alt="">
                <h3><?php echo $row['name']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <p class="price">₱<?php echo $row['price']; ?></p>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>
