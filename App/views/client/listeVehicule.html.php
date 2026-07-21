<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client - Liste des véhicules</title>

    <link rel="stylesheet" href="/css/client/listeVehicule.css">
</head>

<body>

    <!-- HEADER AVEC NAVIGATION -->
    <header class="header">

        <div class="breadcrumb">
            <span>Dashboard</span>
            <span>/</span>
            <strong>Client</strong>
        </div>


        <nav class="main-nav">

            <a href="#" class="active">Liste véhicules</a>

            <a href="#">Facture</a>

            <a href="#">Historique</a>

        </nav>


        <div class="profile">

            <img src="profil.jpg" alt="Photo profil">

            <span>Jean</span>

        </div>

    </header>


    <div class="container">


        <!-- CONTENU PRINCIPAL -->
        <main class="content">


            <div class="page-header">

        <h1>Liste des véhicules disponibles</h1>

        <!-- BARRE DE RECHERCHE -->
        <div class="search-box">

            <input type="text" placeholder="Rechercher une voiture..." class="search-input">

            <!-- <button class="btn-search">
            </button> -->

        </div>

    </div>


            <!-- GRILLE DE CARTES -->
            <div class="vehicles-grid">


                <!-- Carte 1 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Toyota</span>

                    </div>

                    <div class="card-image">

                        <img src="toyota-yaris.jpg" alt="Toyota Yaris">

                    </div>

                    <div class="card-body">

                        <h3 class="model">Yaris</h3>

                        <p class="year">2024</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">15 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


                <!-- Carte 2 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Peugeot</span>

                    </div>

                    <div class="card-image">

                        <img src="peugeot-3008.jpg" alt="Peugeot 3008">

                    </div>

                    <div class="card-body">

                        <h3 class="model">3008 GT</h3>

                        <p class="year">2023</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">45 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


                <!-- Carte 3 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Mercedes</span>

                    </div>

                    <div class="card-image">

                        <img src="mercedes-classe-c.jpg" alt="Mercedes Classe C">

                    </div>

                    <div class="card-body">

                        <h3 class="model">Classe C 220d</h3>

                        <p class="year">2024</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">75 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


                <!-- Carte 4 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Renault</span>

                    </div>

                    <div class="card-image">

                        <img src="renault-clio.jpg" alt="Renault Clio">

                    </div>

                    <div class="card-body">

                        <h3 class="model">Clio V</h3>

                        <p class="year">2023</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">18 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


                <!-- Carte 5 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Land Rover</span>

                    </div>

                    <div class="card-image">

                        <img src="range-rover.jpg" alt="Range Rover Sport">

                    </div>

                    <div class="card-body">

                        <h3 class="model">Range Rover Sport</h3>

                        <p class="year">2024</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">120 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


                <!-- Carte 6 -->
                <div class="vehicle-card">

                    <div class="card-header">

                        <span class="brand">Volkswagen</span>

                    </div>

                    <div class="card-image">

                        <img src="vw-tiguan.jpg" alt="Volkswagen Tiguan">

                    </div>

                    <div class="card-body">

                        <h3 class="model">Tiguan</h3>

                        <p class="year">2023</p>

                    </div>

                    <div class="card-footer">

                        <span class="price">38 000 FCFA<span>/jour</span></span>

                        <button class="btn-info">Voir infos</button>

                    </div>

                </div>


            </div>



        </main>



    </div>


</body>
</html>