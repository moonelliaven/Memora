<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Ambil couple_id user
$stmt = mysqli_prepare($conn, "SELECT couple_id FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $couple_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$couple_id = (int) ($couple_id ?? 0);

// Ambil gallery
$rows = [];

if (empty($couple_id)) {
    // Belum punya partner — hanya foto sendiri
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, user_id, image, title, memory_date
         FROM gallery
         WHERE user_id = ?
         ORDER BY created_at DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $user_id);
} else {
    // Sudah affinity — tampilkan foto semua member dengan couple_id yang sama
    $stmt = mysqli_prepare(
        $conn,
        "SELECT g.id, g.user_id, g.image, g.title, g.memory_date
         FROM gallery g
         INNER JOIN users u ON g.user_id = u.id
         WHERE u.couple_id = ?
         ORDER BY g.created_at DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $couple_id);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $gid, $guser_id, $gimage, $gtitle, $gmemory_date);

while (mysqli_stmt_fetch($stmt)) {
    $rows[] = [
        'id'          => $gid,
        'user_id'     => $guser_id,
        'image'       => $gimage,
        'title'       => $gtitle,
        'memory_date' => $gmemory_date,
    ];
}
mysqli_stmt_close($stmt);

// Apakah user boleh aksi ke foto tertentu?
// Jika sudah couple → boleh aksi ke SEMUA foto dalam couple
// Jika belum couple → hanya foto milik sendiri
function canAct($row_user_id, $current_user_id, $couple_id) {
    if (!empty($couple_id)) return true;        // sudah partner → boleh semua
    return (int)$row_user_id === $current_user_id; // belum → hanya milik sendiri
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>
    <link rel="icon" type="image/png" href="../img/logo-2.png">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="dashboard">
    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>
    <main class="content">
        <div class="header">
            <?php include 'header.php'; ?>
        </div>
        <div class="showcase">
            <div class="gallery-top">
                <div class="gallery-title">
                    <h2>Our Gallery 📸</h2>
                    <p>Every memory deserves a place.</p>
                </div>
                <div class="gallery-tools">
                    <input
                        type="text"
                        class="search-gallery"
                        placeholder="Search photos..."
                        oninput="filterGallery(this.value)">
                    <button
                        class="add-btn"
                        onclick="window.location='gallery_add.php'">
                        <i class="fa-solid fa-plus"></i>
                        Add Photo
                    </button>
                </div>
            </div>

            <div class="gallery-grid" id="galleryGrid">
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $row): ?>
                    <div class="gallery-card" data-title="<?php echo e(strtolower($row['title'])); ?>">
                        <img
                            src="../uploads/gallery/<?php echo e(basename($row['image'])); ?>"
                            alt="<?php echo e($row['title']); ?>">

                        <div class="gallery-info">
                            <?php if (!empty($row['title'])): ?>
                                <h4><?php echo e($row['title']); ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($row['memory_date'])): ?>
                                <span><?php echo e(date("d F Y", strtotime($row['memory_date']))); ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if (canAct($row['user_id'], $user_id, $couple_id)): ?>
                            <a href="gallery_delete.php?id=<?php echo (int)$row['id']; ?>"
                            class="btn-action delete-btn"
                            onclick="return confirm('Delete this photo?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <div class="gallery-empty">
                        <i class="fa-regular fa-image"></i>
                        <h3>No Memories Yet</h3>
                        <p>Start saving beautiful moments together 💕</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script>
function filterGallery(query) {
    const cards = document.querySelectorAll('.gallery-card');
    const q = query.toLowerCase().trim();
    cards.forEach(card => {
        const title = card.dataset.title || '';
        card.style.display = (!q || title.includes(q)) ? '' : 'none';
    });
}
</script>
</body>
</html>