<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booki</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/2bb90c57b5.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <section id="findhebergement">
            <h1>Trouvez votre hébergement pour des vacances de rêve</h1>
            <p>En plein centre ville ou en pleine nature</p>

            <form action="POST">
                <i class="fa-solid fa-location-dot"></i>
                <input id="searchCity" type="text" placeholder="Marseille, France">
                <input id="search" type="submit" value="Rechercher">
                <button id="displayOnMobile"><i class="fa-sharp fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div>
                <h3>Filtres</h3>
                <ul id="filters">
                    <li><a href="#"><i class="fa-solid fa-money-bill-1-wave"></i> Économique</a></li>
                    <li><a href=""><i class="fa-solid fa-person"></i> Familial</a></li>
                    <li><a href=""><i class="fa-solid fa-heart"></i> Romantique</a></li>
                    <li><a href=""><i class="fa-solid fa-dog"></i> Animaux autorisés</a></li>
                </ul>
            </div>
            

            <p id="findHebergement"><i class="fa-solid fa-info"></i> Plus de 500 logements sont disponibles dans cette ville</p>
        </section>

        <section id="hebergementAndPopulaire">
            <div id="hebergements">
                <h2>Hébergement à Marseille</h2>

                <div>
                    <?php include 'tableauH.php';?>

                    <?php foreach ($hotels as $hotel) : ?>
                    <article>
                        <a href="single_hebergement.php?id=<?= $hotel['id'] ?>">
                            <img src="<?= $hotel['src']; ?>" alt="<?= $hotel['alt']; ?>">

                            <div class="infozone">
                                <h3><?= $hotel['title'] ?></h3>
                                <p><?= $hotel['price'] ?></p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star empty"></i>
                                </div>
                            </div>
                        </a>
                    </article>
                    <?php endforeach ?>
                </div>
            </div>
            <aside>
                <div>
                    <h2>Les plus populaires</h2>
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div id="aside_card">
                    <?php foreach ($populaires as $populaire) : ?>
                    <article>
                        <a href="single_populaire.php?id=<?= $populaire['id'] ?>">
                            <img src="<?= $populaire['src']; ?>" alt="<?= $populaire['alt']; ?>">
    
                            <div class="infozone">
                                <div>
                                    <h3><?= $populaire['title'] ?></h3>
                                    <p><?= $populaire['price'] ?></p>
                                </div>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star empty"></i>
                                </div>
                            </div>
                        </a>
                    </article>
                    <?php endforeach ?>
                </div>

            </aside>
        </section>

        <section id="activites">
            <h2>Activités à Marseille</h2>
            <div>
                <?php foreach ($activites as $activite) : ?>
                <a href="single_activite.php?id=<?= $activite['id'] ?>">
                    <figure>
                        <img src=" <?= $activite['src']; ?>" alt="<?= $activite['alt']; ?>">
                        <figcaption>
                            <?= $activite['title'] ?>
                        </figcaption>
                    </figure>
                </a>
                <?php endforeach ?>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>