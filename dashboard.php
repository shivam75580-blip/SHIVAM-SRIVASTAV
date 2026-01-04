<?php
session_start();

if (!isset($_SESSION['userdata'])) {
    header("location: ../routes/login.html");
    exit();
}

$userdata = $_SESSION['userdata'];
$groupdata = isset($_SESSION['groupdata']) ? $_SESSION['groupdata'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Voting System - Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8ffe8;
            margin: 0;
            padding: 0;
        }

        #headerSection {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            position: relative;
        }

        #backBtn, #logoutBtn, #resultBtn {
            background-color: #4e4e4e;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            position: absolute;
            top: 15px;
        }

        #backBtn:hover, #logoutBtn:hover, #resultBtn:hover {
            background-color: #333;
        }

        #backBtn { left: 20px; }
        #logoutBtn { right: 20px; }
        #resultBtn {
            right: 110px;
            background-color: #008CBA;
        }

        #mainSection {
            display: flex;
            justify-content: space-around;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .profile, .group {
            background-color: white;
            width: 40%;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            border: 1px solid #4CAF50;
        }

        .profile img {
            display: block;
            margin: 0 auto 15px auto;
            width: 120px;
            height: 120px;
            border-radius: 50%;
        }

        .status { font-weight: bold; font-size: 16px; }
        .status .voted { color: green; }
        .status .not-voted { color: red; }

        /* ✅ Group design fix */
        .group-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f9fff9;
            border: 1px solid #4CAF50;
            border-radius: 12px;
            padding: 10px 15px;
            margin-bottom: 15px;
        }

        .group-left img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }

        .group-center {
            flex-grow: 1;
            padding-left: 15px;
            text-align: left;
        }

        .group-center b {
            font-size: 18px;
            color: #333;
        }

        .group-center span {
            display: block;
            font-size: 14px;
            color: #555;
        }

        .vote-btn, .voted-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .vote-btn {
            background-color: #007bff;
            color: white;
        }

        .vote-btn:hover {
            background-color: #0056b3;
        }

        .voted-btn {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>
    <div id="headerSection">
        <button id="backBtn" onclick="window.location='../routes/login.html'">Back</button>
        <h2>Online Voting System</h2>
        <button id="resultBtn" onclick="window.location='../routes/result.php'">Result</button>
        <button id="logoutBtn" onclick="window.location='../api/logout.php'">Logout</button>
    </div>

    <div id="mainSection">
        <!-- ✅ User Info -->
        <div class="profile">
            <img src="../uploads/<?php echo $userdata['photo']; ?>" alt="Profile Photo">
            <p><b>Name:</b> <?php echo $userdata['name']; ?></p>
            <p><b>Mobile:</b> <?php echo $userdata['mobile']; ?></p>
            <p><b>Address:</b> <?php echo $userdata['address']; ?></p>
            <p class="status">
                <b>Status:</b>
                <?php
                if ($userdata['status'] == 0) {
                    echo '<span class="not-voted">Not Voted ❌</span>';
                } else {
                    echo '<span class="voted">Voted 🟢</span>';
                }
                ?>
            </p>
        </div>

        <!-- ✅ Group Info -->
        <div class="group">
            <?php
            if (!empty($groupdata)) {
                foreach ($groupdata as $group) {
                    $votes = isset($group['vote']) ? $group['vote'] : 0;

                    echo '
                    <div class="group-row">
                        <div class="group-left">
                            <img src="../uploads/'.$group['photo'].'" alt="Group Logo">
                        </div>
                        <div class="group-center">
                            <b>'.$group['name'].'</b>
                            <span>Votes: '.$votes.'</span>
                        </div>
                        <div class="group-right">';

                    if ($userdata['status'] == 1 && isset($userdata['voted_to']) && $userdata['voted_to'] == $group['id']) {
                        echo '<button class="voted-btn">Voted ✅</button>';
                    } elseif ($userdata['status'] == 0) {
                        echo '
                        <form method="POST" action="../api/vote.php">
                            <input type="hidden" name="gvotes" value="'.$votes.'">
                            <input type="hidden" name="gid" value="'.$group['id'].'">
                            <button class="vote-btn">Vote</button>
                        </form>';
                    } else {
                        echo '<button class="voted-btn" disabled>Voted ✅</button>';
                    }

                    echo '
                        </div>
                    </div>';
                }
            } else {
                echo '<h3>No groups found!</h3>';
            }
            ?>
        </div>
    </div>
</body>
</html>
