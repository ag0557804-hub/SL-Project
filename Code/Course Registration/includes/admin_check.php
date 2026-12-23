<?php
// Include AFTER auth_check.php (and functions.php) on any page restricted to admins.
if ($currentUserRole !== 'admin') {
    flash('danger', 'That page is only available to administrators.');
    redirect('dashboard.php');
}
