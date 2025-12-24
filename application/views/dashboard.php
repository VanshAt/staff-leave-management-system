<?php $page="home"; include "header.php"; ?>
              
              

<?php if($user->role == 1) { include "principal_dashboard.php"; } ?>

<?php if($user->role == 2) { include "hod_dashboard.php"; } ?>


<?php if($user->role == 3) { include "staff_dashboard.php"; } ?>

<?php include "footer.php"; ?>