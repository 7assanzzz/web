<?php
    include "include/db.php";
    include "include/form.php";
    include "include/select.php";
    include "include/close.php";




?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">

    <title>Document</title>
</head>
<body>
    


<div class="text">

<h3>Win with Hassan! </h3>
<p>Hurry up </p>
<div id="timer"></div>
<p>Last chance to register and win a free program copy </p>

<div class="click">
    <a href="">Comming Soon</a>
</div>

</div>


<div class="form-box">
<form method="POST" action="index.php">
<div class="form-input">
    <input type="text"name="fname" id="fname" value="<?php echo $fname?>" placeholder="First Name" required>
    <!-- <?php echo $error_feilds['fnameError'] ?> -->
    <input type="text"name="lname" id="lname" value="<?php echo $lname?>" placeholder="Lirst Name" required>
    <!-- <?php echo $error_feilds['lnameError'] ?> -->

    <input type="email"name="email" id="email" value="<?php echo $email?>" placeholder="Email" required>
    <!-- <?php echo $error_feilds['emailError'] ?> -->

</div>
<div class="form-submit">
    <input type="submit"name="submit" value="Send">
</div>

</form>

</div>
<!-- 
<div class="container">

<?php foreach($users as $user):  ?>

    <h1> <?php echo  htmlspecialchars($user['fname']) . ' ' .  htmlspecialchars($user['lname']) . '<br>' .  htmlspecialchars($user['email']);?> </h1> 
    <?php endforeach?>
</div>
 -->
<div class="winner">
    <button id="win">Win</button>
</div>
<div class="container">
    <table id="done">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['fname']) ?></td>
                    <td><?= htmlspecialchars($user['lname']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<script src="js/main.js"></script>
    
</body>
</html>