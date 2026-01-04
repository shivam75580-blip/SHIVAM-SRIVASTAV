<?php
session_start();
include("../api/connect.php");

if (!isset($_SESSION['userdata'])) {
    header("location: login.html");
    exit();
}

$userdata = $_SESSION['userdata'];

// ✅ Fetch all candidates (groups)
$query = "SELECT name, mobile, photo, vote FROM user WHERE role = 2";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("<p style='color:red; text-align:center; font-weight:bold;'>Database Query Failed: " . mysqli_error($connect) . "</p>");
}

$totalCandidates = mysqli_num_rows($result);
$totalVotes = 0;

$candidates = [];
if ($totalCandidates > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $totalVotes += $row['vote'];
        $candidates[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Voting Result</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0fff0;
        margin: 0;
        padding: 0;
    }

    #headerSection {
        background-color: #4CAF50;
        color: white;
        text-align: center;
        padding: 15px 0;
        font-size: 24px;
        font-weight: bold;
        position: relative;
    }

    #logoutBtn {
        position: absolute;
        right: 20px;
        top: 15px;
        background-color: white;
        color: #4CAF50;
        border: none;
        border-radius: 20px;
        padding: 8px 15px;
        cursor: pointer;
        font-weight: bold;
    }

    #logoutBtn:hover {
        background-color: #ddd;
    }

    #main {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        margin: 30px;
    }

    .statusBox, .generatorBox {
        background-color: #fff;
        border: 2px solid #4CAF50;
        border-radius: 10px;
        width: 40%;
        padding: 20px;
        text-align: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h3 {
        color: #4CAF50;
        font-style: italic;
    }

    .red {
        color: red;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table, th, td {
        border: 1px solid #4CAF50;
    }

    th, td {
        padding: 8px;
        text-align: center;
    }

    #candidateSection {
        width: 80%;
        margin: 40px auto;
        background-color: #fff;
        border: 2px solid #4CAF50;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        padding: 20px;
    }

    #candidateSection h2 {
        color: #4CAF50;
        text-align: center;
        margin-bottom: 20px;
    }

    .candidate {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        border-bottom: 1px solid #ddd;
    }

    .candidate img {
        border-radius: 50%;
        width: 70px;
        height: 70px;
        object-fit: cover;
        margin-right: 20px;
    }

    .candidate:last-child {
        border-bottom: none;
    }
</style>
</head>
<body>
    <div id="headerSection">
        Online Voting System
        <button id="logoutBtn" onclick="window.location='../api/logout.php'">Logout</button>
    </div>

    <div id="main">
        <div class="statusBox">
            <h3>Voting Status</h3>
            <p><b><?php echo $totalVotes; ?> / <?php echo $totalCandidates; ?></b> Votes done</p>
            <p class="red">Remaining votes: <?php echo $totalCandidates - $totalVotes; ?></p>
            <table>
                <tr>
                    <th>Sr.no.</th>
                    <th>Name</th>
                    <th>Mobile</th>
                </tr>
                <?php
                $i = 1;
                foreach ($candidates as $cand) {
                    echo "<tr>
                            <td>".$i++."</td>
                            <td>".$cand['name']."</td>
                            <td>".$cand['mobile']."</td>
                          </tr>";
                }
                ?>
            </table>
        </div>

        <div class="generatorBox">
            <h3>Generator</h3>
            <p>Generate verification code</p>
            <button style="background-color: #008CBA; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer;"
                onclick="generateCode()">Generate</button>
            <p class="red" style="margin-top:10px;">Please do not share this code with anyone!</p>
            <p id="codeBox" style="font-weight:bold; font-size:18px; color:#4CAF50; margin-top:10px;"></p>
        </div>
    </div>

    <div id="candidateSection">
        <h2>Candidates</h2>
        <?php
        if (count($candidates) > 0) {
            foreach ($candidates as $cand) {
                echo '
                <div class="candidate">
                    <div style="display:flex; align-items:center;">
                        <img src="../uploads/'.$cand['photo'].'" alt="Candidate">
                        <b>'.$cand['name'].'</b>
                    </div>
                    <b style="color:#4CAF50;">Votes: '.$cand['vote'].'</b>
                </div>';
            }
        } else {
            echo '<p style="text-align:center; color:red;">No candidates found!</p>';
        }
        ?>
    </div>

    <script>
        function generateCode() {
            const code = Math.floor(100000 + Math.random() * 900000);
            document.getElementById("codeBox").innerText = "Your Code: " + code;
        }
    </script>
</body>
</html>
