<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
.image-gallery {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.image-item {
    width: 100%;
    text-align: center;
}

.image-item img {
    width: 100%;
    height: auto;
    max-height: 500px;
    object-fit: cover;
    border-radius: 2px;
    border: 2px solid rgb(231,231,231); /* <-- added border here */

}

.image-date {
    margin-top: 8px;
    font-size: 14px;
    color: #555;
}
</style>


</head>
<body>
<div class="preloader"></div>
<?php include_once ('../includes/faculty_header.php') ?>

    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-home" aria-hidden="true"></i> Home / Announcement</h1>
                    <div class="subtitle">
                    Latest Event Announcement: Stay updated with our upcoming events!
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Event Announcement
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive">
                            <div class="table-responsive" id="announcement">
                                <div class="image-gallery">
                                    <?php
                                    include('../includes/config/db_connect.php'); // adjust path if needed

                                    $query = "SELECT title, event_poster, location, course, year_level, section, created_at FROM events ORDER BY created_at DESC";
                                    $result = mysqli_query($conn, $query);

                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            $poster = (!empty($row['event_poster'])) ? '../admin/assets/poster/' . $row['event_poster'] : '../assets/image/default_profile.jpg';
                                            $date = date('F d, Y', strtotime($row['created_at']));
                                            $course = htmlspecialchars($row['course']);
                                            $year_level = htmlspecialchars($row['year_level']);
                                            $section = htmlspecialchars($row['section']);
                                            $location = htmlspecialchars($row['location']);
                                    ?>
                                        <div class="image-item">
                                            <img src="<?php echo $poster; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                                            <div class="image-date">
                                                Event for <?php echo "$course - $year_level, $section at $location, happening on $date."; ?>
                                            </div>
                                            <hr>
                                        </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<p>No events available.</p>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>