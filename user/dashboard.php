<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$me = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$user_id'"
    )
);

$couple_id  = $me['couple_id'];
$partner    = null;
$days_together = null;

if(!empty($couple_id)){

    $partner_q = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE couple_id='$couple_id'
         AND id != '$user_id'"
    );

    if(mysqli_num_rows($partner_q) > 0){
        $partner = mysqli_fetch_assoc($partner_q);
    }

    $couple = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM couples WHERE id='$couple_id'"
        )
    );

    if(!empty($couple['created_at'])){
        $start = new DateTime($couple['created_at']);
        $now   = new DateTime();
        $days_together = (int)$start->diff($now)->days;
    }
}

/* COUNTS */

$photobox_count = 0;
$gallery_count = 0;
$link_count = 0;

if(!empty($couple_id)){

    $r = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as c FROM photobox WHERE couple_id='$couple_id'"
    ));
    $photobox_count = $r['c'];

    $r = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as c FROM gallery WHERE couple_id='$couple_id'"
    ));
    $gallery_count = $r['c'];

    $r = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as c FROM links WHERE couple_id='$couple_id'"
    ));
    $link_count = $r['c'];
}

/* RECENT MEMORIES — latest 3 from photobox */

$recent = [];

if(!empty($couple_id)){
    $rq = mysqli_query(
        $conn,
        "SELECT title, created_at, 'photobox' as source
         FROM photobox
         WHERE couple_id='$couple_id'
         ORDER BY created_at DESC
         LIMIT 3"
    );
    while($row = mysqli_fetch_assoc($rq)){
        $recent[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo-2.png">
    <style>
        .welcome-banner {
            background: #fde8ef;
            border-radius: 20px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            border: 1px solid #f3dce4;
        }

        .welcome-banner h1 {
            font-size: 22px;
            color: #333;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .welcome-banner p {
            font-size: 14px;
            color: #b07090;
        }

        .heart-deco {
            font-size: 60px;
            opacity: 0.2;
            user-select: none;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid #f3dce4;
            text-align: center;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(255, 182, 193, .1);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(226, 106, 146, .15);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #fde8ef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: #e26a92;
            font-size: 20px;
        }

        .stat-num {
            font-size: 26px;
            font-weight: 700;
            color: #333;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            color: #999;
            font-weight: 500;
        }

        .bottom-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .section-card {
            background: #fff;
            border-radius: 20px;
            padding: 22px;
            border: 1px solid #f3dce4;
            box-shadow: 0 4px 15px rgba(255, 182, 193, .1);
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #e26a92;
        }

        /* AFFINITY MINI */

        .affinity-mini {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .badge-connected {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fde8ef;
            color: #e26a92;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
        }

        .couple-row {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .mini-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            overflow: hidden;
        }

        .mini-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mini-heart {
            color: #e26a92;
            font-size: 26px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50%       { transform: scale(1.2); }
        }

        .couple-names {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #666;
            font-weight: 500;
        }

        .quote-box {
            background: #fde8ef;
            border-radius: 14px;
            padding: 14px 18px;
            text-align: center;
            width: 100%;
        }

        .quote-box p {
            font-size: 13px;
            color: #c05a7e;
            font-style: italic;
            line-height: 1.5;
        }

        .no-affinity-msg {
            text-align: center;
            padding: 20px 0;
            color: #bbb;
            font-size: 14px;
        }

        .no-affinity-msg i {
            font-size: 36px;
            color: #f0c0d0;
            display: block;
            margin-bottom: 10px;
        }

        /* RECENT MEMORIES */

        .memory-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #fde8ef;
        }

        .memory-item:last-child {
            border-bottom: none;
        }

        .mem-thumb {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #fde8ef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e26a92;
            font-size: 18px;
            flex-shrink: 0;
        }

        .mem-info h4 {
            font-size: 14px;
            color: #333;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .mem-info span {
            font-size: 12px;
            color: #bbb;
        }

        .empty-recent {
            text-align: center;
            padding: 30px 0;
            color: #ccc;
            font-size: 14px;
        }

        .empty-recent i {
            font-size: 32px;
            display: block;
            margin-bottom: 8px;
            color: #f0c0d0;
        }
    </style>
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

            <!-- WELCOME BANNER -->
            <div class="welcome-banner">
                <div>
                    <h1>
                        Welcome back,
                        <?php echo htmlspecialchars($me['name'] ?: $me['username']); ?>
                        💕
                    </h1>
                    <p>Every moment with you is a memory worth keeping.</p>
                </div>
                <div class="heart-deco">💕</div>
            </div>

            <!-- STATS ROW -->
            <div class="stats-row">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div class="stat-num"><?php echo $photobox_count; ?></div>
                    <div class="stat-label">Photobox</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-images"></i>
                    </div>
                    <div class="stat-num"><?php echo $gallery_count; ?></div>
                    <div class="stat-label">Galleries</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-link"></i>
                    </div>
                    <div class="stat-num"><?php echo $link_count; ?></div>
                    <div class="stat-label">Links</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-calendar-heart"></i>
                    </div>
                    <div class="stat-num">
                        <?php echo $days_together !== null ? $days_together : '—'; ?>
                    </div>
                    <div class="stat-label">Days Together</div>
                </div>

            </div>

            <!-- BOTTOM ROW -->
            <div class="bottom-row">

                <!-- AFFINITY MINI -->
                <div class="section-card">

                    <div class="section-title">
                        <i class="fa-solid fa-heart"></i>
                        Your Affinity
                    </div>

                    <?php if($partner): ?>

                        <div class="affinity-mini">

                            <div class="badge-connected">
                                <i class="fa-solid fa-heart"></i>
                                Soul Connected
                            </div>

                            <div class="couple-row">

                                <!-- me -->
                                <div class="mini-avatar" style="background:#e26a92;">
                                    <?php
                                    $avatarDir = '../uploads/avatar/';
                                    if(!empty($me['avatar']) && file_exists($avatarDir.$me['avatar'])){
                                        echo '<img src="'.$avatarDir.htmlspecialchars($me['avatar']).'" alt="avatar">';
                                    } else {
                                        echo strtoupper(substr($me['username'],0,1));
                                    }
                                    ?>
                                </div>

                                <div class="mini-heart">
                                    <i class="fa-solid fa-heart"></i>
                                </div>

                                <!-- partner -->
                                <div class="mini-avatar" style="background:#ffb6c9;">
                                    <?php
                                    if(!empty($partner['avatar']) && file_exists($avatarDir.$partner['avatar'])){
                                        echo '<img src="'.$avatarDir.htmlspecialchars($partner['avatar']).'" alt="avatar">';
                                    } else {
                                        echo strtoupper(substr($partner['username'],0,1));
                                    }
                                    ?>
                                </div>

                            </div>

                            <div class="couple-names">
                                <span><?php echo htmlspecialchars($me['name']); ?></span>
                                <span style="color:#ddd;">•</span>
                                <span><?php echo htmlspecialchars($partner['name']); ?></span>
                            </div>

                            <div class="quote-box">
                                <p>"You are my today and all of my tomorrows." 💕</p>
                            </div>

                        </div>

                    <?php else: ?>

                        <div class="no-affinity-msg">
                            <i class="fa-solid fa-heart-crack"></i>
                            <?php if(empty($me['couple_id'])): ?>
                                You haven't connected with anyone yet.<br>
                                <a href="affinities.php" style="color:#e26a92; font-weight:600;">
                                    Create or join an affinity →
                                </a>
                            <?php else: ?>
                                Waiting for your partner to join...<br>
                                <a href="affinities.php" style="color:#e26a92; font-weight:600;">
                                    Share your invite code →
                                </a>
                            <?php endif; ?>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- RECENT MEMORIES -->
                <div class="section-card">

                    <div class="section-title">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Recent Memories
                    </div>

                    <?php if(count($recent) > 0): ?>

                        <?php foreach($recent as $mem): ?>
                            <div class="memory-item">
                                <div class="mem-thumb">
                                    <i class="fa-solid fa-camera"></i>
                                </div>
                                <div class="mem-info">
                                    <h4><?php echo htmlspecialchars($mem['title']); ?></h4>
                                    <span>
                                        <?php
                                        $d = new DateTime($mem['created_at']);
                                        $diff = (new DateTime())->diff($d);
                                        if($diff->days == 0)      echo 'Today';
                                        elseif($diff->days == 1)  echo 'Yesterday';
                                        elseif($diff->days < 7)   echo $diff->days . ' days ago';
                                        elseif($diff->days < 30)  echo ceil($diff->days/7) . ' weeks ago';
                                        else                       echo $d->format('d M Y');
                                        ?>
                                        · <?php echo $mem['source']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-recent">
                            <i class="fa-solid fa-photo-film"></i>
                            No memories yet.<br>
                            <a href="photobox.php" style="color:#e26a92; font-weight:600;">
                                Add your first memory →
                            </a>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>