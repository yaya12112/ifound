<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota</title>
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="nav-left">
        <a href="dashboard.php"><img src="img/logo.png" alt=""></a>
            <a href="movie_list_admin.php">Movies</a>
            <a href="movie_list_admin.php">Tv Shows</a>
            <a href="">People</a>
            <a href="">More</a>
        </div>
        <div class="nav-right">
            <a href="loginform.php">Logout</a>
        </div>
    </div>

    <!-- Table -->
    <div class="container pt-2 pb-3 mt-3 mb-3">
            <div class="recent-movies">
                <h4 style="margin-left: 5px;">Recent Movies</h4>
                <div class="row">
                    <?php
                    $query = "SELECT * FROM detail";
                    $no = 1;
                    if ($result = mysqli_query($connection, $query)) {
                        while ($row = mysqli_fetch_assoc($result)){
                        if ($row['type'] == 1) {
                            $type = "Movie";
                        }else {
                            $type = "TV Series";
                        }

                        if ($row['status'] == 2) {
                            $status = "Not yet aired";
                        }elseif($row['status'] == 2){
                            $status = "Currently airing";
                        }else {
                            $status = "Finished aired";
                        }

                        if ($row['rating'] == 4) {
                            $rating = "G";
                        }elseif($row['rating'] == 3){
                            $rating = "PG";
                        }elseif($row['rating'] == 2){
                            $rating = "PG-13";
                        }elseif($row['rating'] == 1){
                            $rating = "R";
                        }else {
                            $rating = "NC-17";
                        }
                        echo "
                        <div class='col-6'>
                            <div class='mb-3'>
                                <div class='recent-card mt-1 mt-1 pt-2 pb-3 row g-0' style='padding-left: 0.50rem; padding-right: 0.50rem;'>
                                    <div class='col-2'style='margin:0; padding:0;'>
                                        <img src='uploads/".$row['poster']."' class='img-fluid rounded-start' alt='...'>
                                    </div>
                                    <div class='col-10' style='margin:0; padding:0;'>
                                        <div class='recent-card-detail'>
                                            <h5>".$row['title']."</h5>
                                            <table width='100%' style='font-size: small; color: white'>
                                                <tr>
                                                    <td>Type</td>
                                                    <td>: ".$type."</td>
                                                </tr>
                                                <tr>
                                                    <td>Episode</td>
                                                    <td>: ".$row['episode']."</td>
                                                </tr>
                                                <tr>
                                                    <td>Status</td>
                                                    <td>: ".$status."</td>
                                                </tr>
                                                <tr>
                                                    <td>Premiered</td>
                                                    <td>: ".$row['premiered']."</td>
                                                </tr>
                                                <tr>
                                                    <td>Genre</td>
                                                    <td>: ".$row['genre']."</td>
                                                </tr>
                                                <tr>
                                                    <td>Score</td>
                                                    <td>: ".$row['score']."</td>
                                                </tr>
                                                <tr>
                                                    <td>Duration</td>
                                                    <td>: ".$row['duration']."</td>
                                                </tr>
                                                <tr>
                                                    <td>Rating</td>
                                                    <td>: ".$rating."</td>
                                                </tr>
                                            </table>
                                            <br>
                                            <p style='font-size: small; text-align: justify;'>Synopsis:<br>".$row['synopsis']."</p>
                                            <a href='hapusfilm.php?i=".$row['id']."'class='btn' onclick='return confirm(\"Anda yakin ingin menghapus data ini?\")' style='margin-left: 1px; margin-right: 1px; color: #193b8b; background-color: white; width: 70px; font-weight: 600; font-size: small; position: relative; float: right;'>Hapus</a>
                                            <a href='editfilm.php?i=".$row['id']."'class='btn' style='margin-left: 1px; margin-right: 1px; color: #193b8b; background-color: white; width: 70px; font-weight: 600; font-size: small; position: relative; float: right;'>Edit</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ";
                        $no++;
                        }
                    } ?>
                <center>
                    <a href="tambahfilm.php" class="btn" style="margin-left: 1px; margin-right: 1px; color: white; background-color: #1d35b9; width: 30%; height: 50px;display: table-cell; vertical-align: middle;">Tambah Film</a>
                </center>
                </div>
            </div>
        </div>

    <!-- Footer -->
    <div class="footer">
            
    </div>

    <script src="js/bootstrap.js"></script>

    
</body>
</html>