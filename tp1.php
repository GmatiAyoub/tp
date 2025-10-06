<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nom = $_GET['nom'];
    $cin = $_GET['cin'];
    $email = $_GET['email'];
    echo 'bonjour'.$nom.'votre cin est'.$cin.'et votre email est'.$email.':';
    ?>
    
</body>
</html>