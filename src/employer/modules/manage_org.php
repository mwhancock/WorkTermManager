<?php

 if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}


?>

<html>
     <h3>Employer Details</h3>
        <form id="details" method="get">
            <label>Organization:
                <input type="text" name="orgName" placeholder="Sample">
            </label>
            <label>Industry:
                <input type="text" name="industrySector" placeholder="Sample">
            </label>
            <label>Email
                <input type="text" name="email" placeholder="Sample">
            </label>
            <label>Contact Person:
                <input type="text" name="contactPerson" placeholder="Sample">
            </label>
            <button type="submit">Update details</button>
        </form>
</html>
