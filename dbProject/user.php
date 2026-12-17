<?php
    // Must run before any HTML output, otherwise header() redirect fails
    if(!isset($_GET['id'])){
        header("location: users.php");
        exit();
    }
    $userId = $_GET['id'];

    include 'templates/header.php';
?>

<h3>User Details</h3>
<div class="container">
    <div class="row">

            <!-- Show details of a single user -->
             <?php include 'includes/users/user.php'; ?>

            <form id="userForm" action="includes/users/editUser.php" method="POST">
                <div class="container border rounded-5 mt-8 px-8 main">
                    <div class="row my-5">
                        <div class="col d-flex justify-content-center">
                            <h1>Account Details</h1>
                        </div>
                    </div>
                    
                    <input type="hidden" id="userId" name="userId" value="<?php echo $_GET['id'];?>">

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="username" class="mt-auto mb-auto">Username:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="text" id="username" name="username" placeholder="joeborg" class="form-control rounded-3" disabled value="<?php echo $user['username'];?>" >
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="firstName" class="mt-auto mb-auto">Name:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="text" id="firstName" name="firstName" placeholder="Joe" class="form-control rounded-3" value="<?php echo $user['firstName'];?>">
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="lastName" class="mt-auto mb-auto">Surname:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="text" id="lastName" name="lastName" placeholder="Borg" class="form-control rounded-3" value="<?php echo $user['lastName'];?>">
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="dob" class="mt-auto mb-auto">Date of Birth:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="date" id="dob" name="dob" placeholder="Borg" class="form-control rounded-3" value="<?php echo $user['dob'];?>">
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="email" class="mt-auto mb-auto">Email:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="email" id="email" name="email" placeholder="joeborg@gmail.com" class="form-control rounded-3" disabled value="<?php echo $user['email'];?>">
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="password" class="mt-auto mb-auto">Password:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="password" id="password" name="password" class="form-control rounded-3">
                        </div>
                    </div>

                    <div class="row my-3">
                        <div class="col-3 d-flex justify-content-end">
                            <label for="confirmPassword" class="mt-auto mb-auto">Confirm Password:</label>
                        </div>
                        <div class="col-9 form-field">
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control rounded-3">
                        </div>
                    </div>

                    <div class="row my-5">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="btn-solid theme-danger" name="submit" id="submit">Submit</button>
                        </div>
                    </div>

                </div>
            </form>

    </div>
</div>

<!-- Success / error messages (same as in register.php) -->
        <?php
            // print_r($_GET);
            if(isset($_GET['success']) && $_GET['success'] == "true") {
                ?>
                    <div class="container ">
                        <div class="row">
                            <div class="col-6 mx-auto border border-success rounded-5 mt-8 px-8 pt-5 fg-success bg-subtle-success">
                                <h5>Success</h5>
                                <p>Your account has been updated!</p>
                            </div>
                        </div>
                    </div>
                <?php
            }

            if(isset($_GET['success']) && $_GET['success'] == "false"){
                ?>
                    <div class="container ">
                        <div class="row">
                            <div class="col-6 mx-auto border border-danger rounded-5 mt-8 px-8 pt-5 fg-danger bg-subtle-danger">
                                <h5>Errors:</h5>
                                <ul>
                                    <?php if(isset($_GET['emptyinput'])){ ?>
                                        <li>Please fill in all fields</li>
                                    <?php } ?>
                                    <?php if(isset($_GET['passwordsdonotmatch'])){ ?>
                                        <li>Passwords must match</li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php
            }
        ?>

<?php include 'templates/footer.php'; ?>