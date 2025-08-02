<?php
    include "koneksi.php";
    
    $title = $_POST['txtTitle'];
    $poster = $_POST['selPoster'];
    $synopsis = $_POST['txtSynopsis'];
    $type = $_POST['selType'];
    $episode = $_POST['txtEpisode'];
    $status = $_POST['selStatus'];
    $premiered = $_POST['txtPremiered'];
    $genre = $_POST['txtGenre'];
    $score = $_POST['txtScore'];
    $duration = $_POST['txtDuration'];
    $rating = $_POST['selRating'];

    // echo $nama . "<br>";
    // echo $alamat . "<br>";
    // echo $email . "<br>";
    // echo $telp . "<br>";
    // echo $gender;

    if (isset($_POST['i'])){
        // Update
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["selPoster"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $connection->error;
            $uploadOk = 0;
            die();
        }
        
        if (move_uploaded_file($_FILES["selPoster"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["selPoster"]["name"])). " has been uploaded.";
            $poster = basename( $_FILES["selPoster"]["name"]);
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
        $query = "UPDATE detail SET 
        title='".$title."', 
        poster='".$poster."', 
        synopsis='".$synopsis."', 
        type='".$type."', 
        episode='".$episode."',
        status='".$status."',
        premiered='".$premiered."',
        genre='".$genre."',
        score='".$score."',
        duration='".$duration."',
        rating='".$rating."'
        WHERE id=".$_POST['i'].";";
    }
    else{
        // Insert
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["selPoster"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $connection->error;
            $uploadOk = 0;
            die();
        }
        
        if (move_uploaded_file($_FILES["selPoster"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["selPoster"]["name"])). " has been uploaded.";
            $poster = basename( $_FILES["selPoster"]["name"]);
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
        
        $query = "INSERT INTO detail (title, poster, synopsis, type, episode, status, premiered, genre, score, duration, rating) 
        VALUES ('".$title."', '".$poster."', '".$synopsis."', '".$type."', '".$episode."', '".$status."', '".$premiered."', '".$genre."', '".$score."', '".$duration."', '".$rating."')";
    }  
      
    if ($connection->query($query) === true) {
        echo "Film berhasil ditambahkan!";
        header('Location: movie_list_admin.php');
    }
    else{
        echo "Penambahan Film gagal!";
        $connection->error;
    }   
    
   

?>