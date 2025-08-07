<?php
include('Submit.php')
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Survey System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="survey-container">
        <h1>Basic Survey System</h1>

        <?php if (isset($message)) echo "<p class='message'>$message</p>"; ?>

        <form action="" method="post">

            <label for="name">Name (optional):</label>
            <input type="text" id="name" name="name" placeholder="Enter your name">


            <label for="age">Age Group:</label>
            <select name="age_group" id="age" required>
                <option value="">-- Select Age Group --</option>
                <option value="18-25">18–25</option>
                <option value="26-35">26–35</option>
                <option value="36-45">36–45</option>
                <option value="46+">46+</option>
            </select>

            <label>Gender:</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Male" required> Male</label>
                <label><input type="radio" name="gender" value="Female"> Female</label>
                <label><input type="radio" name="gender" value="Prefer not to say"> Prefer not to say</label>
            </div>

            <label for="satisfaction">How satisfied are you with our service?</label>
            <select name="satisfaction" id="satisfaction" required>
                <option value="">-- Select an Option --</option>
                <option value="Very satisfied">Very satisfied</option>
                <option value="Satisfied">Satisfied</option>
                <option value="Neutral">Neutral</option>
                <option value="Dissatisfied">Dissatisfied</option>
                <option value="Very dissatisfied">Very dissatisfied</option>
            </select>

            <button type="submit">Submit Survey</button>
        </form>
    </div>
</body>

</html>