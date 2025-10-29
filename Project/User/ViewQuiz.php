<?php include("Head.php"); ?>
<?php
include('../Assets/Connections/Connections.php');
session_start();

// Fetch quizzes with category details
$query = "SELECT * FROM tbl_quizz_title t 
INNER JOIN tbl_category c ON c.category_id = t.category_id";
$result = $con->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Quizzes</title>
<style>
    body {
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #dbeafe, #f0f9ff);
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    h1 {
        text-align: center;
        color: #0f172a;
        font-size: 32px;
        margin-top: 30px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    .quiz-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        padding: 40px;
        width: 90%;
        margin: auto;
    }

    .quiz-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.3);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        padding: 25px;
        position: relative;
        overflow: hidden;
        transition: all 0.35s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .quiz-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        background: rgba(255,255,255,0.95);
    }

    .quiz-card::before {
        content: "";
        position: absolute;
        top: -40%;
        left: -40%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at top left, #93c5fd, transparent 50%);
        z-index: 0;
        opacity: 0.15;
        transition: all 0.4s ease;
    }

    .quiz-card:hover::before {
        opacity: 0.3;
        transform: scale(1.1);
    }

    .quiz-title {
        font-size: 22px;
        font-weight: 600;
        color: #1e3a8a;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .quiz-category {
        display: inline-block;
        background: linear-gradient(90deg, #93c5fd, #3b82f6);
        color: #fff;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 13px;
        margin-bottom: 15px;
        position: relative;
        z-index: 1;
    }

    .quiz-info {
        color: #374151;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 25px;
        position: relative;
        z-index: 1;
    }

    .start-btn {
        align-self: flex-start;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(37,99,235,0.3);
        transition: all 0.3s ease;
        z-index: 2;
    }

    .start-btn:hover {
        background: linear-gradient(135deg, #1e40af, #2563eb);
        box-shadow: 0 8px 20px rgba(30,64,175,0.4);
        transform: translateY(-2px);
    }

    .no-quizzes {
        text-align: center;
        font-size: 18px;
        color: #6b7280;
        padding: 60px;
    }
</style>
</head>
<body>

<h1>🧠 Choose Your Quiz</h1>

<div class="quiz-container">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
    <div class="quiz-card">
        <div class="quiz-title"><?php echo htmlspecialchars($row['quizz_title']); ?></div>
        <div class="quiz-category"><?php echo htmlspecialchars($row['category_name']); ?></div>

        <div class="quiz-info">
            <p><strong>Description:</strong> 
                <?php echo !empty($row['quizz_description']) 
                    ? htmlspecialchars($row['quizz_description']) 
                    : 'Test your knowledge and challenge yourself!'; ?>
            </p>
            <p><strong>About:</strong> 
                <?php echo !empty($row['quizz_about']) 
                    ? htmlspecialchars($row['quizz_about']) 
                    : 'This quiz covers interesting facts in this category.'; ?>
            </p>
        </div>

        <!-- ✅ Restart answers & start fresh -->
        <a href="AttendQuiz.php?quiz_id=<?php echo $row['quizz_id']; ?>&restart=1" class="start-btn">Start Quiz ▶️</a>
    </div>
<?php
    }
} else {
    echo "<div class='no-quizzes'>No quizzes available right now. Please check back later!</div>";
}
?>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
