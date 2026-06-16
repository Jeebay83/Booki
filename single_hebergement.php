<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booki</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/vingettes.css">
    <script src="https://kit.fontawesome.com/2bb90c57b5.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php include 'header.php'; ?>


    <main>

    <?php include 'tableauH.php';?>

    <?php 
    $id = $_GET["id"];
    $hotel = null;

        foreach ($hotels as $item){
            if ($item['id'] === $id){
                $hotel = $item;
                break;
            }
        }
        
    ?>
        
            
       <section id="detailvignettes">
        
        <img src="<?= $hotel['src']; ?>" alt="<?= $hotel['alt']; ?>">
        <article>
            <h1><?= $hotel['title'] ?></h1>
            <p class="prixhebergement"><?= $hotel['price'] ?></p>
            <p class="description"><?= $hotel['description'] ?></p>
        </article>
        
       </section>
    </main>
    
    <?php include 'footer.php'; ?>

</body>
</html>