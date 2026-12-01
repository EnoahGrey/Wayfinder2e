<?php
session_start(); //prevents people from typing in page addresses and accessing without logging in

//Security randomly generating GUID 'format originally '%04X%04X-%04X-%04X-%04X%04X%04X'
$UserKey = sprintf('%04X%04X%04X%04X%04X%04X%04X%04X',
    mt_rand(0,65535), mt_rand(0,65535), mt_rand(0, 65535),
    mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535),
    mt_rand(0, 65535), mt_rand(0, 65535));

    //echo md5("fishing" . $UserKey);

    $err="";
    $Username = "";
    $Password = "";
    $Password2 = "";
    $Email = "";

    if($_SESSION["role"]!='admin'){
        header("Location: index.php");
        exit();
    }

    if(isset($_POST["btnSubmit"])){ //did they click add new member?
        //Data Validation
        if(!empty($_POST["txtUsername"])){
            $Username = $_POST["txtUsername"];
        }else{
            $err="username Required";
        }

        if(!empty($_POST["txtPassword"])){
            $Password = $_POST["txtPassword"];
        }else{
            $err="Password Required";
        }

        if(!empty($_POST["txtPassword2"])){
            $Password2 = $_POST["txtPassword2"];
        }else{
            $Password2 = "";
        }

        if($Password != $Password2){
            $err="Passwords do not match";
        }

        if(!empty($_POST["txtRole"])){
            $Role = $_POST["txtRole"];
        }else{
            $err="Role Required";
        }

        if(!empty($_POST["txtEmail"])){
            $Email = $_POST["txtEmail"];
        }else{
            $err="Email Required";
        }

        //if no errors, will touch the database
        if($err==""){
            include '../includes/db.php'; //Connect to Database
            $HashedPass = md5($Password . $UserKey);

            try{
                $sql = mysqli_prepare($con, "INSERT INTO users (userName, userEmail, userPassword, role, userKey) VALUES (?,?,?,?,?)");
                mysqli_stmt_bind_param($sql, "sssss", $Username, $Email, $HashedPass, $Role, $UserKey); //'s' is a string, 'i' is an integer
                mysqli_stmt_execute($sql);
                
                $err="Member added to Database";
                // clear form fields on success
                $_POST = []; // Clears the $_POST array
                $Username = ""; 
                $Password = ""; 
                $Password2 = ""; 
                $Role = ""; 
                $Email = "";
            } catch (mysqli_sql_exception $ex) {
                // Error code 1062 is MySQL's code for a duplicate unique entry
                if ($ex->getCode() == 1062) {
                    $err = "That username or email is already registered.";
                } else {
                    $err = "Database error: " . $ex->getMessage();
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivium</title>
    <style>
        .item1{ grid-area: header}
        .item2{ grid-area: Username}
        .item3{ grid-area: UsernameInput}
        .item4{ grid-area: Password}
        .item5{ grid-area: PasswordInput}
        .item6{ grid-area: Password2}
        .item7{ grid-area: Password2Input}
        .item8{ grid-area: Role}
        .item9{ grid-area: RoleInput}
        .item10{ grid-area: Email}
        .item11{ grid-area: EmailInput}
        .item12{ grid-area: footer}

        .gridContainer{
            margin-top: 50px;
            /*Margin Left/Right to center container*/
            margin-right: auto;
            margin-left: auto;
            display: grid;
            grid-template-areas:
                'header header' /*all on string that lays out grid.*/
                'Username UsernameInput'
                'Password PasswordInput'
                'Password2 Password2Input'
                'Role RoleInput'
                'Email EmailInput'
                'footer footer';

                padding: 0;
                width: 60%;
            }

            div{
                border: 1px solid;
                text-align: center;
                padding: 10px 0;
                font-side: 20px;
            }
    </style>
    <link><?php include '../includes/styleLink.php'; ?></link>
</head>
<body>
    <header><?php include '../includes/header.php'; ?></header>
    <nav class="navbar"><?php include '../includes/nav.php'; ?></nav>
    <main>
        <h3>Admin Page</h3>
        <h3 id="err"><?=$err?></h3>
        <form method="post">
            <div class="gridContainer">
                <div class="item1">Add New Member</div>
                <div class="item2">Username</div>
                <div class="item3"><input type="text" name="txtUsername" id="txtUsername" value="<?=$Username?>" minlength="5" size="60"></div>
                <div class="item4">Password</div>
                <div class="item5"><input type="text" name="txtPassword" id="txtPassword"
                                            value="<?=$Password?>" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{5,}"
                                            placeholder="Must contain a number, upper and lower case letter, and at least 5 characters" size="60"></div>
                <div class="item6">Retype Password</div>
                <div class="item7"><input type="password" name="txtPassword2" id="txtPassword2" value="<?=$Password2?>" minlength="5" size="60"></div>
                <div class="item8">Role</div>
                <div class="item9">
                    <select name="txtRole" id="txtRole">
                        <?php
                            try{
                                include '../includes/db.php';
                                //Record Set
                                $rs = mysqli_query($con, "SELECT * FROM role");
                                while ($row = mysqli_fetch_array($rs)) //fill an array with table data
                                {
                                    $role = $row['roleID'];
                                    $Role = $row['roleName'];
                                    echo "<option value='$role'>$Role</option>";
                                }                                
                            } catch (mysqli_sql_exception $ex) {
                                echo $ex;
                            }                            
                        ?>
                    </select>
                </div>
                <div class="item10">Email</div>
                <div class="item11"><input type="email" name="txtEmail" id="txtEmail" value="<?=$Email?>" size="60"></div>
                <div class="item12"><input type="submit" value="Create New User" name="btnSubmit"></div>
            </div>
        </form>
    </main>
    <footer><?php include '../includes/footer.php'; ?></footer>
</body>
</html>