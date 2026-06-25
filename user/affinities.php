<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id']; // ✅ cast int, aman dari SQL injection

$me = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id")
);

/* CREATE INVITE */
if (isset($_POST['create_affinity'])) {
    if (empty($me['couple_id'])) {
        $code = strtoupper(substr(md5(rand()), 0, 8));

        mysqli_query($conn, "INSERT INTO couples(invite_code) VALUES('$code')");
        $couple_id = mysqli_insert_id($conn);

        mysqli_query($conn, "UPDATE users SET couple_id=$couple_id WHERE id=$user_id");

        header("Location: affinities.php");
        exit;
    }
}

/* JOIN */
if (isset($_POST['join_affinity'])) {
    $invite_code = mysqli_real_escape_string($conn, $_POST['invite_code']);

    $check = mysqli_query($conn, "SELECT * FROM couples WHERE invite_code='$invite_code'");

    if (mysqli_num_rows($check) > 0) {
        $couple = mysqli_fetch_assoc($check);
        mysqli_query($conn, "UPDATE users SET couple_id={$couple['id']} WHERE id=$user_id");
        header("Location: affinities.php");
        exit;
    } else {
        echo "<script>alert('Invalid invite code!');</script>";
    }
}

/* UNLINK */
if (isset($_POST['unlink_affinity'])) {
    $couple_id = (int) $me['couple_id']; // ✅ cast int

    mysqli_query($conn, "UPDATE users SET couple_id=NULL WHERE couple_id=$couple_id");
    mysqli_query($conn, "DELETE FROM couples WHERE id=$couple_id");

    echo "<script>alert('Affinity disconnected.'); window.location='affinities.php';</script>";
    exit;
}

/* REFRESH USER */
$me = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id")
);

$partner      = null;
$invite_code  = null;
$couple       = null;       // ✅ init dulu
$couple_id    = null;       // ✅ init dulu
$relationship = '';
$memory_total = 0;
$timeline_total = 0;
$link_total   = 0;

if (!empty($me['couple_id'])) {
    $couple_id = (int) $me['couple_id'];

    $couple = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM couples WHERE id=$couple_id")
    );

    $invite_code = $couple['invite_code'];

    $partner_query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE couple_id=$couple_id AND id != $user_id"
    );

    if (mysqli_num_rows($partner_query) > 0) {
        $partner = mysqli_fetch_assoc($partner_query);
    }

    // ✅ Hanya hitung kalau couple_id ada
    if (!empty($couple['anniversary_date'])) {
        $start = new DateTime($couple['anniversary_date']);
        $diff  = (new DateTime())->diff($start);
        $relationship = $diff->y . ' Year ' . $diff->m . ' Month ' . $diff->d . ' Day';
    }

    $memory_total = mysqli_num_rows(
        mysqli_query($conn, "SELECT id FROM photobox WHERE user_id IN (SELECT id FROM users WHERE couple_id=$couple_id)")
    );
    $timeline_total = mysqli_num_rows(
        mysqli_query($conn, "SELECT id FROM timeline WHERE couple_id=$couple_id")
    );
    $link_total = mysqli_num_rows(
        mysqli_query($conn, "SELECT id FROM links WHERE couple_id=$couple_id")
    );
}

/* AVATAR HELPER */
function renderAvatar($user, $extraClass = '') {
    $avatarDir = '../uploads/avatar/';
    if (!empty($user['avatar']) && file_exists($avatarDir . $user['avatar'])) {
        echo '<img src="' . $avatarDir . htmlspecialchars($user['avatar']) . '" alt="avatar" class="aff-avatar-img ' . $extraClass . '">';
    } else {
        echo '<div class="aff-avatar ' . $extraClass . '">' . strtoupper(substr($user['username'], 0, 1)) . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="../img/logo-2.png">
<title>Memora</title>

<link rel="stylesheet" href="../css/main.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
.aff-avatar-img {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 8px auto;
}
</style>
</head>
<body>

<div class="dashboard">

    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>

    <main class="content">

        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>

        <div class="showcase">

<?php if(empty($me['couple_id'])){ ?>

            <div class="showcase-header">
                <h2>Connect With Your Lover</h2>
                <p>Create or join an affinity 💕 </p>
            </div>

            <form method="POST">
                <button type="submit"
                    name="create_affinity"
                    class="edit-btn">
                    Create Invite Code
                </button>
            </form>

            <br><br>

            <form method="POST">
                <div class="form-group">
                    <label>Invite Code</label>
                    <input
                        type="text"
                        name="invite_code"
                        placeholder="ABCD1234"
                        required>
                </div>

                <br>

                <button
                    type="submit"
                    name="join_affinity"
                    class="edit-btn">
                    Join Affinity
                </button>
            </form>

<?php } else { ?>

            <div class="showcase-header">
                <h2>Your Affinity</h2>
                <p>
                    Bound together by memories 💕
                </p>
            </div>
            <?php if($partner == null){ ?>
                <div class="waiting-box">

    <div class="waiting-icon">
        <i class="fa-solid fa-heart-circle-plus"></i>
    </div>

    <h3>Waiting For Your Lover</h3>

    <p>Share this code with your partner to connect your memories together.</p>

    <div class="invite-box">
        <?php echo $invite_code; ?>
    </div>

    <button
        class="add-btn"
        onclick="copyCode()">
        <i class="fa-regular fa-copy"></i>
        Copy Code
    </button>
</div>
            <?php } else { ?>

<div class="affinity-wrapper">

    <div class="affinity-status">
        <i class="fa-solid fa-heart"></i>
        Soul Connected
    </div>

    <!-- Couple Card -->
    <div class="affinity-card">

        <div class="user-side">
            <?php renderAvatar($me); ?>
            <h3><?php echo $me['name']; ?></h3>
            <span>@<?php echo $me['username']; ?></span>
        </div>

        <div class="love-center">
            <div class="heart-circle">
                <i class="fa-solid fa-heart"></i>
            </div>
            <span>Connected</span>
        </div>

        <div class="user-side">
            <?php renderAvatar($partner); ?>
            <h3><?php echo $partner['name']; ?></h3>
            <span>@<?php echo $partner['username']; ?></span>
        </div>

    </div>

    <!-- Info Cards -->
    <div class="affinity-info-grid">

        <!-- Together Card -->
        <div class="relationship-card">

            <div class="relationship-icon">
                <i class="fa-solid fa-heart"></i>
            </div>

            <div class="relationship-info">
                <h4>Together For</h4>

                <p>
                    <?php
                    echo empty($relationship)
                        ? 'Anniversary not set'
                        : $relationship;
                    ?>
                </p>
            </div>

        </div>

        <!-- Anniversary Card -->
        <div class="relationship-card anniversary-card">

            <div class="anniversary-info">

                <div class="relationship-icon">
                    <i class="fa-regular fa-calendar-heart"></i>
                </div>

                <div class="relationship-info">
                    <h4>Anniversary Date</h4>

                    <p>
                        <?php
                        if (!empty($couple['anniversary_date'])) {
                            echo date(
                                'd F Y',
                                strtotime(
                                    $couple['anniversary_date']
                                )
                            );
                        } else {
                            echo 'Not Set';
                        }
                        ?>
                    </p>
                </div>

            </div>

            <a
                href="anniversary_edit.php"
                class="add-btn">

                <i class="fa-regular fa-calendar"></i>
                Set

            </a>

        </div>

    </div>

    <!-- Statistics -->
    <div class="affinity-stats">

        <div class="stat-card">
            <i class="fa-regular fa-image"></i>

            <h3>
                <?php echo $memory_total; ?>
            </h3>

            <span>Memories</span>
        </div>

        <div class="stat-card">
            <i class="fa-regular fa-clock"></i>

            <h3>
                <?php echo $timeline_total; ?>
            </h3>

            <span>Timeline</span>
        </div>

        <div class="stat-card">
            <i class="fa-solid fa-link"></i>

            <h3>
                <?php echo $link_total; ?>
            </h3>

            <span>Links</span>
        </div>

    </div>

    <!-- Unlink -->
    <form action="affinities_unlink.php" method="POST">

        <button
            type="submit"
            class="unlink-btn"
            onclick="
                return confirm(
                    'Disconnect this affinity?'
                )
            ">

            <i class="fa-solid fa-heart-crack"></i>
            Unlink Affinity

        </button>

    </form>

</div>


            <?php } ?>
<?php } ?>
        </div>
    </main>
</div>
<script>
function copyCode(){
    const code =
    document.querySelector('.invite-box')
    .innerText;
    navigator.clipboard.writeText(code);
    alert('Invite code copied!');
}
</script>
</body>
</html>