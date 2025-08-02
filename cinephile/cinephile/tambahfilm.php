<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
    <!-- CSS -->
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

    <!-- Form -->
    <div class="container pt-2 pb-3 mt-3 mb-3">
        <center>
            <h4>Tambah Data Film</h4>
            <form action="simpanfilm.php" method="POST" enctype="multipart/form-data">
                <div class="tabel-form mt-3" style="background-color: #193b8b; border-radius: 10px; width: 43%; padding: 20px; color: white;">
                    <table width="100%">
                        <tr>
                            <td width="20%"><label for="txtTitle">Title </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtTitle" id="txtTitle" style="width: 100%; margin-bottom:3px; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtSynopsis">Synopsis </label></td>
                            <td width="5%">:</td>
                            <td><textarea name="txtSynopsis" id="txtSynopsis" style="width: 100%; margin-bottom:3px; height: 150px; padding: 12px 20px; box-sizing: border-box; border: 2px solid #ccc; border-radius: 4px; background-color: #f8f8f8; resize: none;"></textarea></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="selPoster">Poster </label></td>
                            <td width="5%">:</td>
                            <td><input type="file" name="selPoster" id="selPoster" style="margin-bottom: 3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="selType">Type </label></td>
                            <td width="5%">:</td>
                            <td><select name="selType" id="selType" style="width: 100%; margin-bottom:3px;">
                                <option disabled selected hidden value="">Choose Type</option>
                                <option value="1">Movie</option>
                                <option value="0">TV Series</option>
                            </select></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtEpisode">Episode </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtEpisode" id="txtEpisode" style="width: 100%; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="selStatus">Type </label></td>
                            <td width="5%">:</td>
                            <td><select name="selStatus" id="selStatus" style="width: 100%; margin-bottom:3px;">
                                <option disabled selected hidden value="">Choose Status</option>
                                <option value="2">Not yet aired</option>
                                <option value="1">Currently airing</option>
                                <option value="0">Finished airing</option>
                            </select></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtPremiered">Premiered </label></td>
                            <td width="5%">:</td>
                            <td><input type="date" name="txtPremiered" id="txtPremiered" style="width: 100%; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtGenre">Genre </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtGenre" id="txtGenre" style="width: 100%; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtScore">Score </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtScore" id="txtScore" style="width: 100%; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="txtDuration">Duration </label></td>
                            <td width="5%">:</td>
                            <td><input type="text" name="txtDuration" id="txtDuration" style="width: 100%; margin-bottom:3px;"></td>
                        </tr>
                        <tr>
                            <td width="20%"><label for="selRating">Rating </label></td>
                            <td width="5%">:</td>
                            <td><select name="selRating" id="selRating" style="width: 100%; margin-bottom:3px;">
                                <option disabled selected hidden value="">Choose Rating</option>
                                <option value="4">G</option>
                                <option value="3">PG</option>
                                <option value="2">PG-13</option>
                                <option value="1">R</option>
                                <option value="0">NC-17</option>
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

    <!-- Footer -->
    <div class="footer">
            
    </div>
</body>
</html>