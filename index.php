<?php
include 'db.php';

// ดึงข่าวด่วนด้านซ้าย 15 ข้อ
$sql_side = "SELECT id, title, created_at FROM tbl_news ORDER BY created_at DESC LIMIT 15";
$result_side = $conn->query($sql_side);

// ดึงรูปภาพ 5 ข่าวล่าสุดทำสไลด์ขนาดเล็ก
$sql_slide = "SELECT n.id, n.title, i.image_path 
              FROM tbl_news_images i 
              JOIN tbl_news n ON i.news_id = n.id 
              GROUP BY n.id 
              ORDER BY n.created_at DESC LIMIT 5";
$result_slide = $conn->query($sql_slide);

// ดึงรายการข่าวตรงกลางหน้าละ 10 ข้อ
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

$sql_main = "SELECT id, title, created_at FROM tbl_news ORDER BY created_at DESC LIMIT $start, $limit";
$result_main = $conn->query($sql_main);

$total_result = $conn->query("SELECT COUNT(id) AS id FROM tbl_news");
$news_count = $total_result->fetch_assoc();
$total_pages = ceil($news_count['id'] / $limit);
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ເວັບໄຊຂ່າວສານ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
    
    <!-- ฝั่งซ้าย: ข่าวด่วน (จะซ่อนออโต้เมื่อเปิดในมือถือ) -->
<aside class="sidebar-left">
    
    <h2>ວັນເວລາປະຈຸບັນ</h2>
    <div style="padding: 15px 0 30px 0; border-bottom: 1px solid #f5f5f7; margin-bottom: 25px; text-align: center;">
        <div id="live-date" style="font-size: 1.1rem; font-weight: 600; color: #0071e3; margin-bottom: 5px;">-</div>
        <div id="live-time" style="font-size: 2.2rem; font-weight: 700; color: #1d1d1f; letter-spacing: -0.03em; line-height: 1;">00:00:00</div>
</aside>
<script>
function updateClock() {
    const now = new Date();
    
    // แสดงรูปแบบวันและวันที่ของลาว
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const laoDate = now.toLocaleDateString('lo-LA', options);
    
    // จัดรูปแบบเวลาให้เคลื่อนไหว Real-time
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const laoTime = `${hours}:${minutes}:${seconds}`;
    
    document.getElementById('live-date').textContent = laoDate;
    document.getElementById('live-time').textContent = laoTime;
}

// อัปเดตเวลาทุกๆ 1 วินาที
setInterval(updateClock, 1000);
updateClock(); // รันคำสั่งทันทีเมื่อหน้าเว็บโหลดเสร็จ
</script>

    <!-- ส่วนกลาง: เนื้อหาและสไลด์ขนาดเล็ก -->
    <main class="main-content">
        <header>
            <h2><a href="index.php">Snan.99</a></h2>
        </header>

        <!-- สไลด์รูปภาพขนาดเล็กกะทัดรัด รองรับ Auto-slide -->
        <?php if ($result_slide && $result_slide->num_rows > 0): ?>
            <div class="slider-wrapper">
                <div class="slider-container">
                    <button class="slider-btn btn-prev" onclick="moveSlide(-1)">❮</button>
                    <button class="slider-btn btn-next" onclick="moveSlide(1)">❯</button>
                    
                    <div class="slides" id="slides">
                        <?php 
                        $slide_index = 0;
                        while($slide_row = $result_slide->fetch_assoc()) {
                            echo "<div class='slide-item'>";
                            echo "<img src='" . htmlspecialchars($slide_row['image_path']) . "' alt='Slide Image'>";
                            echo "<div class='slide-caption'>";
                            echo "<a href='detail.php?id=" . $slide_row['id'] . "'>" . htmlspecialchars($slide_row['title']) . "</a>";
                            echo "</div>";
                            echo "</div>";
                            $slide_index++;
                        }
                        ?>
                    </div>

                    <div class="slider-dots">
                        <?php for($i = 0; $i < $slide_index; $i++): ?>
                            <span class="dot <?php echo ($i === 0) ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i; ?>)"></span>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- รายการข่าว 10 หัวข้อ -->
        <ul class="news-list">
            <?php
            if ($result_main && $result_main->num_rows > 0) {
                while($row = $result_main->fetch_assoc()) {
                    $date = date('d/m/Y', strtotime($row['created_at']));
                    echo "<li class='news-item'>";
                    echo "<a href='detail.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a>";
                    echo "<div class='news-date'>ລົງວັນທີ: " . $date . "</div>";
                    echo "</li>";
                }
            } else { echo "<p style='color:#86868b;'>ບໍ່ມີຂໍ້ມູນຂ່າວໃນເວລານີ້.</p>"; }
            ?>
        </ul>

        <!-- ปุ่มเปลี่ยนหน้า -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=<?php echo $i; ?>" class="<?php echo ($page == $i) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- ฝั่งขวา: โฆษณา (จะซ่อนออโต้เมื่อเปิดในแท็บเล็ตและมือถือ) -->
    <aside class="sidebar-right">
        <div class="ad-box">
            <img src="image/banner.JFIF" alt="Advertisement" style="width: 100%; height: auto;">
        </div>
        <div class="ad-box">
            <img src="image/sananh.jpg" alt="Advertisement" style="width: 100%; height: auto;">
        </div>
    </aside>


</div>

<script>
let currentIndex = 0;
const slides = document.getElementById('slides');
const dots = document.querySelectorAll('.dot');
const totalSlides = dots.length;

function updateSlidePosition() {
    if(slides && totalSlides > 0) {
        slides.style.transform = `translateX(-${currentIndex * 100}%)`;
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
}

function moveSlide(direction) {
    currentIndex = (currentIndex + direction + totalSlides) % totalSlides;
    updateSlidePosition();
}

function currentSlide(index) {
    currentIndex = index;
    updateSlidePosition();
}

if(totalSlides > 0) {
    setInterval(() => { moveSlide(1); }, 5000); // ทำงานอัตโนมัติเปลี่ยนทุก 5 วินาที
}
</script>

</body>
</html>