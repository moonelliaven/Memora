<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include_once '../db.php';

$id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($result);
?>
            
            <div class="left">
                <h3>Dashboard</h3>
                <span>Every memory matters 💕</span>
            </div>
            <div class="right">
                <button class="icon-btn">
                    <i class="fa-regular fa-bell"></i>
                </button>
                <div class="profile">
                    <div class="avatar">
                        <?php if(!empty($user['avatar']) && file_exists("../uploads/avatar/" . $user['avatar'])): ?>
                            <img src="../uploads/avatar/<?php echo htmlspecialchars($user['avatar']); ?>"
                                alt="Avatar">
                        <?php else: ?>
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div class="info">
                        <h4><?php echo $_SESSION['username']; ?></h4>
                        <span>Member</span>
                    </div>
                </div>
            </div>