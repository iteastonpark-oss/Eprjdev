<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 3/26/2017
 * Time: 11:38 AM
 */
?>

<div class="loader"></div>
<style>
    .loader {
        border: 16px solid #f3f3f3; /* Light grey */
        border-top: 16px solid #3498db; /* Blue */
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 2s linear infinite;
        opacity: 0.8;
        position: fixed;
        bottom: 2%;
        right: 2%;
        z-index: 9999;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .loader {
        border-top: 16px solid blue;
        border-right: 16px solid green;
        border-bottom: 16px solid red;
    }
</style>
<script>
    $(document).ready(function () {
        $('.loader').hide();
    });
</script>