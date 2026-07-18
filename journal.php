<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Digital Journal</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="header">

        <div>

            <h1>
                <i class="fa-solid fa-book-open"></i>
                Digital Journal
            </h1>

            <p style="margin-top:8px;font-size:18px;">
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                </strong>
                👋
            </p>

        </div>

        <div>

            <button id="themeBtn">
                🌙 Dark Mode
            </button>

           <a href="logout.php"
onclick="return confirm('Are you sure you want to logout?')">

                <button
                style="background:#dc3545;color:white;margin-left:10px;">

                    Logout

                </button>

            </a>

        </div>

    </div>

    <div class="stats">

        <div class="card">

            <h2 id="totalEntries">0</h2>

            <p>Total Entries</p>

        </div>

        <div class="card">

            <h2 id="todayEntries">0</h2>

            <p>Today's Entries</p>

        </div>

    </div>

    <div class="journal-form">

        <form id="journalForm">

            <input type="hidden" id="id">

            <input
            type="text"
            id="title"
            placeholder="Journal Title"
            required>

            <input
            type="date"
            id="entry_date"
            required>

            <select id="mood">

                <option value="😊 Happy">😊 Happy</option>

                <option value="😐 Neutral">😐 Neutral</option>

                <option value="😢 Sad">😢 Sad</option>

                <option value="😡 Angry">😡 Angry</option>

                <option value="🤩 Excited">🤩 Excited</option>

            </select>

            <textarea
            id="content"
            placeholder="Write your thoughts..."
            required></textarea>

            <button type="submit">

                Save Entry

            </button>

        </form>

    </div>

    <input

    type="text"

    id="search"

    placeholder="🔍 Search journal by title...">

    <div id="journalList"></div>

</div>

<script src="script.js"></script>
<footer style="
margin-top:40px;
text-align:center;
padding:20px;
color:#777;
font-size:15px;">

© 2026 Digital Journal | Developed by Sai Mani

</footer>
</body>

</html>