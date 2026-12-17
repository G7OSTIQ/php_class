<div class="card card-row" style="max-width: 540px;">
  <div class="card-body">
    <h4 class="card-title"><?php echo $firstName." ".$lastName." (".$username.")"; ?></h4>
    <p class="card-text">Email:<?php echo $email; ?></p>
    <p class="card-text"><small class="fg-2">Date of Birth: <?php echo $dob; ?></small></p>
        <a href="user.php?id=<?php echo $userId; ?>" class="btn-solid theme-primary mx-auto">Details</a>

  </div>

        
  <!-- <img src="https://static.vecteezy.com/system/resources/previews/024/983/914/non_2x/simple-user-default-icon-free-png.png" class="card-img-end" alt="..."> -->
</div>


