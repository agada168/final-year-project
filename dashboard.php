<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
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
            <div class="table-container">
                <table class="full-width-table">
                    <tr>
                        <th>Accepted Appointments</th>
                        <td>
                            <?php
                                    $query = mysqli_query($conn, "SELECT * FROM appointment WHERE status='Accepted';");
                                    $AcptApt = mysqli_num_rows($query);
                                    echo $AcptApt;
                                ?>
                        </td>
                    </tr>
                </table>
                <table class="full-width-table">
                    <tr>
                        <th>Pending Appointments</th>
                        <td>
                            <?php
                                $query = mysqli_query($conn, "SELECT * FROM appointment WHERE status='Pending';");
                                $PendApt = mysqli_num_rows($query);
                                echo $PendApt;
                            ?>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="table-container">
                <table class="full-width-table">
                    <tr>
                        <th>Rejected Appointments</th>
                        <td>
                            <?php
                                $query = mysqli_query($conn, "SELECT * FROM appointment WHERE status='Rejected';");
                                $RejApt = mysqli_num_rows($query);
                                echo $RejApt;
                            ?>
                        </td>
                    </tr>
                </table>
                <table class="full-width-table">
                    <tr>
                        <th>Total Services</th>
                        <td>
                            <?php
                                $query = mysqli_query($conn, "SELECT * FROM services;");
                                $Services = mysqli_num_rows($query);
                                echo $Services;
                            ?>
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </body>
</html>