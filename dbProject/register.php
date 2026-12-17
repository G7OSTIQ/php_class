<?php include 'templates/header.php'; 
require_once $serverRoot."includes/functions.php"
?>

<!-- 
    The way to submit data from a form is through the action attribute. 
    This action will be the path to another PHP file, where we will have code to be executed upon form submission.
    If we want to include JavaScript validation, we can. That will be executed before the action is triggered. 
    You can see last year's (IDM5.1) example for that implementation. 

    However, keep in mind that JS can be turned off on a user's device, so it cannot be the only security we implement.
-->
<form id="registrationForm" action="includes/users/register.php" method="POST">
    <div class="container border rounded-5 mt-8 px-8 main">
        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <h1>Registration Form</h1>
            </div>
        </div>
        
        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="username" class="mt-auto mb-auto">Username:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="username" name="username" placeholder="joeborg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="firstName" class="mt-auto mb-auto">Name:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="firstName" name="firstName" placeholder="Joe" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="lastName" class="mt-auto mb-auto">Surname:</label>
            </div>
            <div class="col-9 form-field">
                <input type="text" id="lastName" name="lastName" placeholder="Borg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="dob" class="mt-auto mb-auto">Date of Birth:</label>
            </div>
            <div class="col-9 form-field">
                <input type="date" id="dob" name="dob" placeholder="Borg" class="form-control rounded-3">
            </div>
        </div>

        <div class="row my-3">
            <div class="col-3 d-flex justify-content-end">
                <label for="email" class="mt-auto mb-auto">Email:</label>
            </div>
            <div class="col-9 form-field">
                <input type="email" id="email" name="email" placeholder="joeborg@gmail.com" class="form-control rounded-3">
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
                <button type="submit" class="btn-solid theme-danger" id="submit" name="submit">Submit</button>
            </div>
        </div>

        
    </div>
</form>

<?php showMessages("Your account has been created!"); ?>