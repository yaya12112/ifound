<?php
include "koneksi.php";
$i = $_GET['i'];
$sql = "SELECT * FROM detail WHERE id='".$i."'";
$result = mysqli_query($connection, $sql);
$data = $result->fetch_assoc();

$title = $data['title'];
$poster = $data['poster'];
$synopsis = $data['synopsis'];
$type = $data['type'];
$episode = $data['episode'];
$status = $data['status'];
$premiered = $data['premiered'];
$genre = $data['genre'];
$score = $data['score'];
$duration = $data['duration'];
$rating = $data['rating'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="nav-left">
            <a href="../dashboard.php"><img src="img/logo.png" alt=""></a>
            <a href="movie_list_admin.php">Movies</a>
            <a href="movie_list_admin.php">Tv Shows</a>
            <a href="">People</a>
            <a href="">More</a>
        </div>
        <div class="nav-right">
            <a href="loginform.php">Logout</a>
        </div>
    </div>

    <!-- Form -->
    <div class="container pt-2 pb-3 mt-3 mb-3">
        <center>
            <h4>Ubah Data Film</h4>
            <form action="simpanfilm.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="i" value="<?= $_GET['i']?>">
                <div class="tabel-form mt-3" style="background-color: #193b8b; border-radius: 10px; width: 43%; padding: 20px; color: white;">
                    <table>
                        <tr>
                            <td width="30%"><label for="txtTitle">Title </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtTitle" id="txtTitle" value="<?php echo $title; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtSynopsis">Synopsis </label></td>
                            <td width="5%">:</td>
                            <td><textarea name="txtSynopsis" id="txtSynopsis" style="width: 100%; margin-bottom:3px; height: 150px; padding: 12px 20px; box-sizing: border-box; border: 2px solid #ccc; border-radius: 4px; background-color: #f8f8f8; resize: none;"><?php echo $synopsis; ?></textarea></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="selPoster">Poster </label></td>
                            <td width="5%">:</td>
                            <td><input type="file" name="selPoster" id="selPoster" value="<?php echo $poster; ?>"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="selType">Type </label></td>
                            <td width="5%">:</td>
                            <td><select name="selType" id="selType" style="width: 100%; margin-bottom:3px; margin-bottom:3px;">
                                <option disabled selected hidden value="">Pilih type</option>
                                <option value="1" <?php if ($type == 1) echo "selected" ?>>Movie</option>
                                <option value="0" <?php if ($type == 0) echo "selected" ?>>TV Series</option>
                            </select></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtEpisode">Episode </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtEpisode" id="txtEpisode" value="<?php echo $episode; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="selStatus">Type </label></td>
                            <td width="5%">:</td>
                            <td><select name="selStatus" id="selStatus" style="width: 100%; margin-bottom:3px; margin-bottom:3px;">
                                <option disabled selected hidden value="">Pilih status</option>
                                <option value="2" <?php if ($status == 2) echo "selected" ?>>Not yet aired</option>
                                <option value="1" <?php if ($status == 1) echo "selected" ?>>Currently airing</option>
                                <option value="0" <?php if ($status == 0) echo "selected" ?>>Finished airing</option>
                            </select></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtPremiered">Premiered </label></td>
                            <td width="5%">:</td>
                            <td><input type="date" name="txtPremiered" id="txtPremiered" value="<?php echo $premiered; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtGenre">Genre </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtGenre" id="txtGenre" value="<?php echo $genre; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtScore">Score </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtScore" id="txtScore" value="<?php echo $score; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="txtDuration">Duration </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtDuration" id="txtDuration" value="<?php echo $duration; ?>" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="30%"><label for="selRating">Rating </label></td>
                            <td width="5%">:</td>
                            <td><select name="selRating" id="selRating" style="width: 100%; margin-bottom:3px; margin-bottom:3px;">
                                <option disabled selected hidden value="">Pilih rating</option>
                                <option value="4" <?php if ($rating == 4) echo "selected" ?>>G</option>
                                <option value="3" <?php if ($rating == 3) echo "selected" ?>>PG</option>
                                <option value="2" <?php if ($rating == 2) echo "selected" ?>>PG-13</option>
                                <option value="1" <?php if ($rating == 1) echo "selected" ?>>R</option>
                                <option value="0" <?php if ($rating == 0) echo "selected" ?>>NC-17</option>
                            </select></td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <br>
                                <div style="display: flex; margin-left: auto; margin-right:auto;">
                                    <input style="margin-left: auto; margin-right:auto;" type="submit" value="Submit">
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </form>
        </center>
    </div>
</body>
</html>