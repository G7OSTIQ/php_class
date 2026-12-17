<div class="container mt-5">
    <div class="row">
        <div class="col-6">
            <div class="card" >
                <?php if($image !== ""){?>
            <img src="<?php echo $image; ?>" alt="User Image">
            <?php }?>
            <div class="card-body">
                <h4 class="card-title"><?php echo $name." ".$surname ?></h4>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><?php echo $age; ?> years old.</li>
                <li class="list-group-item"><?php echo $heard; ?></li>
                <li class="list-group-item d-flex"><?php echo $news; ?></li>
            </ul>
            </div>
        </div>
    </div>
</div>