<?php 
    ob_start();

?>
    <h1>Hello Mr <?= $user->full_name ?></h1>

<?php 
    $title = 'Dshboard';
    $content = ob_get_clean();
    require __DIR__. "/./layer.php";
?>