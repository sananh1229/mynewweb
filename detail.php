<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql_side = "SELECT id, title, created_at FROM tbl_news ORDER BY created_at DESC LIMIT 15";
$result_side = $conn->query($sql_side);

$stmt = $conn->prepare("SELECT title, content, created_at FROM tbl_news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

if (!$news) { die("ບໍ່ພົບຂໍ້ມູນຂ່າວ"); }

$img_stmt = $conn->prepare("SELECT image_path FROM tbl_news_images WHERE news_id = ?");
$img_stmt->bind_param("i", $id);
$img_stmt->execute();
$images_result = $img_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($news['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    
    <!-- ฝั่งซ้าย -->
    <aside class="sidebar-left">
        <h2>ຂ່າວອັບເດດຫຼ້າສຸດ</h2>
        <ul class="timeline-list">
            <?php
            if ($result_side && $result_side->num_rows > 0) {
                while($side_row = $result_side->fetch_assoc()) {
                    $side_date = date('d/m/Y', strtotime($side_row['created_at']));
                    echo "<li class='timeline-item'>";
                    echo "<a href='detail.php?id=" . $side_row['id'] . "'>" . htmlspecialchars($side_row['title']) . "</a>";
                    echo "<div class='timeline-time'>" . $side_date . "</div>";
                    echo "</li>";
                }
            }
            ?>
        </ul>
    </aside>

    <!-- ส่วนเนื้อหาข่าวสารด้านใน -->
    <main class="main-content">
        <nav>
            <a href="index.php" class="btn-back">← ກັບຄືນໜ້າຫຼັກ</a>
        </nav>
                <!-- รูปภาพขนาดกะทัดรัดเรียงต่อกันลงมา -->
        <div class="image-gallery">
            <?php
            while($img = $images_result->fetch_assoc()) {
                echo "<img src='" . htmlspecialchars($img['image_path']) . "' alt='News Image'>";
            }
            ?>
        </div>
        <article>
            <h1 class="news-detail-title"><?php echo htmlspecialchars($news['title']); ?></h1>
            <div class="news-date">ວັນທີລົງ: <?php echo date('d/m/Y H:i', strtotime($news['created_at'])); ?></div>
            
            <p class="news-detail-content"><?php echo htmlspecialchars($news['content']); ?></p>
        </article>
    </main>

    <!-- ฝั่งขวา -->
    <aside class="sidebar-right">
        <div class="ad-box">ພື້ນທີ່ໂຄສະນາ Banner 1</div>
        <div class="ad-box">ພື້ນທີ່ໂຄສະນາ Banner 2</div>
    </aside>

</div>

</body>
</html>