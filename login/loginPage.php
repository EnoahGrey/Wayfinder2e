<?php
session_start(); //prevents people from typing in page addresses and accessing without logging in
$msg="";

    if(!empty($_POST["txtEmail"])){
        if(!empty($_POST["txtPassword"])){

            $email = $_POST["txtEmail"];
            $password = $_POST["txtPassword"];

            include '../includes/db.php'; //connects to database

            $sql = mysqli_prepare($con, "SELECT userID, userEmail, userPassword, role, userKey FROM users WHERE userEmail=?"); //This line, use '?' never another variable. Safe from hacking
            mysqli_stmt_bind_param($sql, "s", $email); //binds the variable to the statement. 's' is a string, 'i' is an integer, 'd' is a double, 'b' is a blob
            mysqli_stmt_execute($sql);
            $result = mysqli_stmt_get_result($sql);
            $row = mysqli_fetch_array($result);

            if($row != null){
                $DBPass = $row["userPassword"];
                $userKey = $row["userKey"];
                $password = md5($password.$userKey);

                if($password==$DBPass){
                    $_SESSION["role"] = $row["role"];
                    $_SESSION["UID"] = $row["userID"];
                    if($row["role"] == 'admin'){
                        header("Location: adminPage.php");
                        exit();
                    }else{
                        header("Location: userPage.php");
                        exit();
                    }
                } else {
                    $msg = "Invalid email or password.";
                }
            } else {
                $msg = "Invalid email or password.";
            }
        } else {
            $msg = "Invalid email or password";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivium</title>
    <link><?php include '../includes/styleLink.php'; ?></link>
    <style>
        .item1{grid-area: header}
        .item2{grid-area: Username}
        .item3{grid-area: UsernameInput}
        .item4{grid-area: Password}
        .item5{grid-area: PasswordInput}
        .item6{grid-area: footer}

        .gridContainer{
            margin-top:50px;
            /*margin left/right to center container*/
            margin-right: auto;
            margin-left: auto;
            display: grid;
            grid-template-areas:
                'header header' /*all on string that lays out grid*/
                'Username UsernameInput'
                'Password PasswordInput'
                'footer footer'
            ;
            padding:0;
            width: 60%;
        }

        div{
            border: 1px solid;
            text-align: center;
            padding: 10px 0;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <header><?php include '../includes/header.php'; ?></header>
    <nav class="navbar"><?php include '../includes/nav.php'; ?></nav>
    <main>
        <h3 id="err"><?=$msg?></h3>
        <form method="post">
            <div class="gridContainer">
                <div class="item1"><h3>User Login</h3></div>
                <div class="item2">Email Address</div>
                <div class="item3"><input type="text" id="txtEmail" name="txtEmail" required size="60"></div>
                <div class="item4">Password</div>
                <div class="item5"><input type="password" id="txtPassword" name="txtPassword" required size="60"></div>
                <div class="item6"><input type="submit" value="Login"></div>
            </div>
        </form>
    </main>
    <footer><?php include '../includes/footer.php'; ?></footer>
</body>
</html>