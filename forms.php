<?php include 'templates/header.php'; ?>



<form action="forms2.php" method="POST">
    <div class="container border border-warning rounded-5 mt-8">
        <div class="row my-5">
            <div class="col d-flex justify-content-center">
                <h1>
                    Event Registration Form
                </h1>
            </div>
        </div>
        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label for="input-name" class="form-label">Name:</label>
            </div>
            <div class="col form-field">
                <input type="text" id="input-name" name="name" placeholder="Joe">
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label for="input-surname" class="form-label">Surname:</label>
            </div>
            <div class="col form-field">
                <input type="text" id="input-surname" name="surname" placeholder="Borg">
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label for="input-age" class="form-label">Age:</label>
            </div>
            <div class="col form-field">
                <input type="number" id="input-age" name="age" placeholder="35">
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label class="form-label">Gender:</label>
            </div>
            <div class="col">
                <div class="form-field">
                    <input type="radio" name="gender" id="input-gender-m" value="male" class="radio theme-secondary">
                    <label for="input-gender-m">Male</label>
                </div>

                <div class="form-field">
                    <input type="radio" name="gender" id="input-gender-f" value="female" class="radio theme-secondary">
                    <label for="input-gender-f">Female</label>
                </div>

                <div class="form-field">
                    <input type="radio" name="gender" id="input-gender-x" value="no" class="radio theme-secondary">
                    <label for="input-gender-x">Prefer not to say</label>
                </div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label class="form-label">How did you hear about us?</label>
            </div>
            <div class="col form-field">
                <select name="heard" id="input-heard" class="form-control">
                    <option value="1">Social Media</option>
                    <option value="2">TV/Radio Ads</option>
                    <option value="3">Word of Mouth</option>
                </select>
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <label class="form-label">Do you want to receive news updates from us?</label>
            </div>
            <div class="col">
                <div class="switch theme-warning form-field">
                    <input type="checkbox" name="news" id="input-news" value="yes">
                </div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col d-flex justify-content-end">
                <button type="submit" class="btn-subtle theme-warning">Submit</button>
            </div>
            <div class="col">
                <button type="reset" class="btn-subtle theme-danger">Reset</button>
            </div>
        </div>
    </div>
</form>





<?php include 'templates/footer.php'; ?>