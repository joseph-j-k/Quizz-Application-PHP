<?php include("Head.php"); ?>
<?php 
session_start();
include('../Assets/Connections/Connections.php');
$user_id = $_SESSION['uid'];
$quiz_id = $_GET["quiz_id"];

// 🧹 Restart: Clear previous attempts and answers
if (isset($_GET['restart']) && $_GET['restart'] == 1) {
    $con->query("DELETE FROM tbl_attempt_answer 
                 WHERE user_id='$user_id' 
                 AND question_id IN (
                     SELECT question_id FROM tbl_questions WHERE quizz_id='$quiz_id'
                 )");
    $con->query("DELETE FROM tbl_attempts 
                 WHERE user_id='$user_id' AND quizz_id='$quiz_id'");
}

// 🧠 Load quiz questions
$qsql = "SELECT * FROM tbl_quizzbody b 
          INNER JOIN tbl_questions q ON q.question_id = b.question_id 
          INNER JOIN tbl_quizz_title t ON t.quizz_id = q.quizz_id 
          WHERE q.quizz_id = '$quiz_id'";
$res = $con->query($qsql);
$questions = [];
while($r = $res->fetch_assoc()) { $questions[] = $r; }
$totalQuestions = count($questions);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PSC Quiz Walle</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<style>
    body { font-family: 'Poppins', sans-serif; background: #f7faff; margin:0; padding:30px 0; }
    #quizContainer {
        width: 60%;
        margin: auto;
        background: white;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    h2 { color: #111827; }
    #scoreBoard {
        background: #fff;
        width: 60%;
        margin: 0 auto 25px;
        text-align: center;
        padding: 12px;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        font-weight: 600;
    }
    input[type="radio"] { margin-right: 8px; }
    .optionText { font-size: 15px; }
    .resultIcon { margin-left: 10px; font-size: 18px; }
    .correct { color: #22c55e; }
    .wrong { color: #ef4444; }
    #nextBtn {
        display: none;
        margin-top: 20px;
        padding: 10px 20px;
        border: none;
        background: #2563eb;
        color: #fff;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }
    #nextBtn:hover { background: #1e40af; }
    .resultCard {
        width: 60%;
        margin: 30px auto;
        text-align: center;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .restart-btn {
        background: #f97316;
        padding: 8px 14px;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
    }
    .restart-btn:hover { background: #ea580c; }
    #redirectProgress {
        width: 100%;
        background: #e5e7eb;
        height: 6px;
        border-radius: 4px;
        margin-top: 10px;
        overflow: hidden;
    }
    #progressFill {
        height: 100%;
        width: 100%;
        background: #2563eb;
        transition: width 0.1s linear;
    }
</style>
</head>
<body>
<p style="margin-top:100px"></P>
<div id="scoreBoard">Score: <span id="scoreValue">0</span> / <?php echo $totalQuestions; ?></div>

<div id="quizContainer">
    <h2 id="quizTitle"><?php echo $questions[0]['quizz_title']; ?></h2>
    <p id="questionText"><b>Question 1:</b> <?php echo $questions[0]['question_text']; ?></p>

    <form class="quizForm" data-qid="<?php echo $questions[0]['question_id']; ?>">
        <?php foreach(['A','B','C','D'] as $opt): ?>
            <div>
                <input type="radio" name="option" value="<?php echo $opt; ?>"> 
                <span class="optionText"><?php echo $questions[0]['option_'.strtolower($opt)]; ?></span>
                <span class="resultIcon"></span>
            </div>
        <?php endforeach; ?>
        <input type="hidden" name="correct_option" value="<?php echo $questions[0]['correct_option']; ?>">
        <button type="button" id="nextBtn">Next</button>
    </form>
</div>

<script>
$(document).ready(function(){
    let questions = <?php echo json_encode($questions); ?>;
    let quizId = <?php echo $quiz_id; ?>;
    let current = 0;
    let total = questions.length;

    // 🧾 Load saved answers
    function loadUserAnswers(callback){
        $.ajax({
            url: '../Assets/AjaxPages/Ajax_get_user_answers.php',
            type: 'POST',
            data: { quiz_id: quizId },
            success: function(resp){ 
                try { callback(JSON.parse(resp)); } 
                catch { callback({}); }
            }
        });
    }

    function showQuestion(index, userAnswers = {}){
        let q = questions[index];
        $('#quizTitle').text(q.quizz_title);
        $('#questionText').html('<b>Question ' + (index+1) + ':</b> ' + q.question_text);
        let form = $('.quizForm');
        form.data('qid', q.question_id);
        form.find('.resultIcon').text('').removeClass('correct wrong');
        form.find('input[type=radio]').prop('checked', false);
        form.find('input[name=correct_option]').val(q.correct_option);

        ['A','B','C','D'].forEach(o=>{
            form.find('input[value="'+o+'"]').siblings('.optionText').text(q['option_'+o.toLowerCase()]);
        });

        if(userAnswers[q.question_id]){
            let selected = userAnswers[q.question_id].selected_option;
            let correct = userAnswers[q.question_id].correct_option;

            form.find('input[value="'+selected+'"]').prop('checked', true);
            if(selected === correct){
                form.find('input[value="'+selected+'"]').siblings('.resultIcon').html('✅').addClass('correct');
            } else {
                form.find('input[value="'+selected+'"]').siblings('.resultIcon').html('❌').addClass('wrong');
                form.find('input[value="'+correct+'"]').siblings('.resultIcon').html('✅').addClass('correct');
            }
            $('#nextBtn').show();
        } else {
            $('#nextBtn').hide();
        }

        $('#nextBtn').text(index === total-1 ? 'Finish' : 'Next');
    }

    function updateScore(){
        $.post('../Assets/AjaxPages/Ajax_get_score.php', {}, function(res){
            $('#scoreValue').text(res);
        });
    }

    $('.quizForm input[type="radio"]').on('change', function(){
        let form = $(this).closest('.quizForm');
        let questionId = form.data('qid');
        let selectedOption = $(this).val();
        let correctOption = form.find('input[name="correct_option"]').val();
        let icon = $(this).siblings('.resultIcon');
        form.find('.resultIcon').text('').removeClass('correct wrong');

        if(selectedOption === correctOption){
            icon.html('✅').addClass('correct');
        } else {
            icon.html('❌').addClass('wrong');
            form.find('input[value="'+correctOption+'"]').siblings('.resultIcon').html('✅').addClass('correct');
        }

        $.post('../Assets/AjaxPages/Ajax_save_answer.php', {
            question_id: questionId,
            selected_option: selectedOption,
            correct_option: correctOption
        }, function(){
            updateScore();
            $('#nextBtn').show();
        });
    });

    $('#nextBtn').on('click', function(){
        if(current < total-1){
            current++;
            loadUserAnswers(function(ans){ showQuestion(current, ans); });
        } else {
            $.post('../Assets/AjaxPages/Ajax_finish_quiz.php', { quiz_id: quizId })
            .done(function(response){
                let res;
                try { res = (typeof response === "object") ? response : JSON.parse(response); }
                catch(e){ console.error('Invalid JSON:', response); alert('Server error'); return; }

                $('#quizContainer').html(`
                    <div class="resultCard">
                        <h2>🎉 Quiz Completed!</h2>
                        <h3>${res.quizz_title}</h3>
                        <p><b>Total Questions:</b> ${res.total}</p>
                        <p><b>Correct Answers:</b> ${res.score}</p>
                        <p><b>Percentage:</b> ${res.percentage}%</p>
                        <h3 style="color:${res.percentage >= 50 ? 'green' : 'red'};">
                            ${res.percentage >= 50 ? 'You Passed ✅' : 'You Failed ❌'}
                        </h3>
                        <a href="AttendQuiz.php?quiz_id=${quizId}&restart=1" class="restart-btn" id="restartBtn">🔄 Restart Quiz</a>
                        <p id="redirectMsg" style="margin-top:15px; color:#555;">Redirecting to quiz list in <span id="countdown">10</span> seconds...</p>
                        <div id="redirectProgress"><div id="progressFill"></div></div>
                    </div>
                `);

                // 🎯 HIGH-PRECISION 10-SECOND TIMER (no delay)
                const totalTime = 10 * 1000;
                const start = performance.now();

                function tick(now) {
                    const elapsed = now - start;
                    const remaining = Math.max(0, totalTime - elapsed);
                    const secondsLeft = Math.ceil(remaining / 1000);

                    $('#countdown').text(secondsLeft);
                    $('#progressFill').css('width', ((remaining / totalTime) * 100) + '%');

                    if (remaining > 0) {
                        requestAnimationFrame(tick);
                    } else {
                        window.location.replace('ViewQuiz.php');
                    }
                }

                requestAnimationFrame(tick);

                // 🛑 Stop timer if Restart clicked
                $(document).on('click', '#restartBtn', function() {
                    window.stop();
                });
            });
        }
    });

    loadUserAnswers(function(ans){ showQuestion(0, ans); });
    updateScore();
});
</script>
</body>
</html>
<?php include("Foot.php"); ?>