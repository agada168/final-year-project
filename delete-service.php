<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Delete Service</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <?php
            session_start();

            $conn = new mysqli("localhost", "root", "", "msms");

            if (strlen($_SESSION['VerifiedAdmin'] == 0)) {
                echo "<script>window.location.href='index.php'</script>";
            } 
        ?>

        <?php include 'includes/sidebar.php' ?>

        <div class="content">
            <form method="post">
                <label for="deleteservice">Select Service to delete:</label>
                <select id="deleteservice" name="deleteservice" required>
                    <?php
                        $query = "SELECT * FROM services";

                        $result = $conn->query($query);

                        if ($result->num_rows > 0) { 
                            while($row = $result->fetch_assoc()) {
                                echo "<option value=". $row["ID"] . ">" . $row["ServiceName"] ."</option>";
                            } 
                        } else { 
                            echo "0 results"; 
                        }
                    ?>
                </select><br>

                <button type="submit" id="submit" name="submit">Delete</button>
            <form>
        </div>
    </body>
</html>