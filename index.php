<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Media Gallery</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-color: #369797;
            --primary-color: #4e73df;
            --secondary-color: #5a5c69;
            --success-color: #1cc88a;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            --border-radius: 12px;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .dashboard-container { margin-top: 50px; margin-bottom: 50px; }
        .card { border-radius: var(--border-radius); border: none; box-shadow: var(--card-shadow); background: #ffffff; }
        .card-title-heading { font-weight: 700; color: var(--secondary-color); border-bottom: 2px solid #eaecf1; padding-bottom: 12px; }
        
        
        .dropzone {
            border: 2px dashed #e1c0b2 !important;
            background: #369797 !important;
            border-radius: var(--border-radius);
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
    
        .swiper { width: 100%; height: 420px; border-radius: var(--border-radius); background: #1a1e24; box-shadow: inset 0 0 40px rgba(0,0,0,0.3); }
        .swiper-slide { display: flex; flex-direction: column; justify-content: flex-start; align-items: center; overflow: hidden; background: #1a1e24; position: relative; padding: 20px; }
        
        .swiper-slide .media-content { display: block; width: 100%; height: 310px; text-align: center; cursor: pointer; text-decoration: none; position: relative; }
        .swiper-slide img { max-width: 100%; max-height: 100%; object-fit: contain; margin: auto; display: block; position: absolute; top: 0; bottom: 0; left: 0; right: 0;}
        
        .swiper-slide .video-wrapper { width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; }
        .swiper-slide video { width: 100%; height: 100%; object-fit: contain; background: #000; outline: none; }
        
       
        .file-placeholder { display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%; color: #fff; padding: 20px; }
        .file-placeholder:hover { color: #4e73df; }

       
        .single-delete-wrapper { width: 100%; text-align: center; z-index: 10; margin-top: 12px; }
        .btn-delete-file { background: #1cc88a; color: white !important; border: none; padding: 5px 22px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; text-decoration: none !important; transition: background 0.2s, transform 0.1s; display: inline-block; }
        .btn-delete-file:hover { background: #17a673; transform: scale(1.02); }

    
        .swiper-button-next, .swiper-button-prev { color: #462b2b !important; background: rgba(0, 0, 0, 0.5); width: 45px; height: 45px; border-radius: 50%; }
        .swiper-button-next:after, .swiper-button-prev:after { font-size: 1.2rem !important; font-weight: bold; }
        .swiper-pagination-bullet { background: #ffffff !important; opacity: 0.5; width: 10px; height: 10px; }
        .swiper-pagination-bullet-active { opacity: 1; background: var(--primary-color) !important; width: 24px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container dashboard-container">
    <div class="row g-4">
        
        <div class="col-md-6">
            <div class="card p-4">
                <h4 class="card-title-heading mb-3">STUDENT MEDIA UPLOADER</h4>
                <form action="upload.php" class="dropzone" id="mediaUploader">
                    <div class="dz-message" data-dz-message>
                        <span><strong>DROPZONE:</strong> Drag & Drop student files here, or Click to Select.</span>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4">
                <h4 class="card-title-heading mb-3">STUDENT GALLERY PREVIEW </h4>
                
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php
                        include 'db.php';
                        
                        
                        if (isset($_GET['delete_file_id'])) {
                            $delete_id = intval($_GET['delete_file_id']);
                            $fetch_query = mysqli_query($conn, "SELECT file_path FROM student_media WHERE id = $delete_id");
                            
                            if ($file_data = mysqli_fetch_assoc($fetch_query)) {
                                $filePath = $file_data['file_path'];
                                if (file_exists($filePath)) {
                                    unlink($filePath);
                                }
                                mysqli_query($conn, "DELETE FROM student_media WHERE id = $delete_id");
                            }
                            echo "<script>window.location.href='index.php';</script>";
                        }

                        $result = mysqli_query($conn, "SELECT * FROM student_media ORDER BY id DESC");
                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $ext = $row['file_type'];
                                echo '<div class="swiper-slide">';
                                
                    
                                echo '<div class="media-content">';
                                if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                    echo '<a href="'.$row['file_path'].'" target="_blank"><img src="'.$row['file_path'].'" alt="Student Image"></a>';
                                } else if(in_array($ext, ['mp4', 'webm', 'ogg', 'mov'])) {
                                    echo '<div class="video-wrapper"><video src="'.$row['file_path'].'" controls preload="metadata"></video></div>';
                                } else {
                                    echo '<a href="'.$row['file_path'].'" target="_blank" class="file-placeholder">';
                                    echo '<p class="fs-1">📄</p>';
                                    echo '<code class="text-info">'.basename($row['file_path']).'</code>';
                                    echo '<span class="d-block text-muted small mt-2">(Click to open direct)</span>';
                                    echo '</a>';
                                }
                                echo '</div>'; 

                                echo '<div class="single-delete-wrapper">';
                                echo '<a href="index.php?delete_file_id='.$row['id'].'" class="btn-delete-file" onclick="return confirm(\'Are you sure you want to delete this file from the gallery?\')">🗑 Delete This File</a>';
                                echo '</div>';

                                echo '</div>'; 
                            }
                        } else {
                            echo '<div class="swiper-slide"><div class="p-5 text-muted text-center">No student media uploaded yet.</div></div>';
                        }
                        ?>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".mySwiper", {
        loop: false,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    });

    Dropzone.autoDiscover = false;

    $(document).ready(function() {
        var myDropzone = new Dropzone("#mediaUploader", {
            paramName: "file",
            maxFilesize: 500,
            acceptedFiles: "image/*,video/*,application/pdf",
            addRemoveLinks: true,
            timeout: 180000,
            init: function() {
                this.on("success", function(file, response) {
                    setTimeout(function() {
                        location.reload(); 
                    }, 1000);
                });
            }
        });
    });
</script>
</body>
</html>