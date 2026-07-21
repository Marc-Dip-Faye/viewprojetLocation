<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Comptable - Enregistrer Location</title>

    <link rel="stylesheet" href="/css/agent/dashboard.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="breadcrumb">
            <span>Dashboard</span>
            <span>/</span>
            <strong>Agent Comptable</strong>
        </div>


        <div class="profile">

            <img src="profil.jpg" alt="Photo profil">

            <span>Sophie</span>

        </div>

    </header>


    <div class="container">


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <h2>Comptabilité</h2>

            <nav>

                <a href="#" class="active">
                    Enregistrer location
                </a>

            </nav>

        </aside>



        <!-- CONTENU PRINCIPAL -->
        <main class="content">


            <div class="page-header">

                <h1>Enregistrer une location</h1>


            </div>


            <!-- BARRE DE RECHERCHE -->
            <!-- BARRE DE SÉLECTION -->
            <div class="search-section">

                <div class="search-box">

                    <select class="search-input" id="vehicle-select">
                        <option value="" disabled selected>
                            Choisir un véhicule disponible...
                        </option>
                        <!-- Seuls les véhicules avec statut "disponible" apparaissent ici -->
                        <option value="1">Toyota Yaris (15 000 FCFA/jour)</option>
                        <option value="3">Mercedes Classe C 220d (75 000 FCFA/jour)</option>
                        <option value="5">Land Rover Range Rover Sport (120 000 FCFA/jour)</option>
                    </select>

                </div>

            </div>


            <!-- TABLEAU / FORMULAIRE -->
            <div class="form-container">

                <div class="form-grid">

                    <!-- Section Départ -->
                    <div class="form-section">

                        <h3>Enregistrer départ</h3>

                        <div class="form-group">

                            <label for="date-depart">Date de départ</label>

                            <input type="date" id="date-depart" class="form-input">

                        </div>

                        <div class="form-group">

                            <label for="heure-depart">Heure de départ</label>

                            <input type="time" id="heure-depart" class="form-input">

                        </div>

                        <button class="btn-save-depart">
                            <span></span> Enregistrer le départ
                        </button>

                    </div>


                    <!-- Section Retour -->
                    <div class="form-section">

                        <h3>Enregistrer retour</h3>

                        <div class="form-group">

                            <label for="date-retour">Date de retour</label>

                            <input type="date" id="date-retour" class="form-input">

                        </div>

                        <div class="form-group">

                            <label for="heure-retour">Heure de retour</label>

                            <input type="time" id="heure-retour" class="form-input">

                        </div>

                        <div class="form-group">

                            <label for="frais-additionnels">Frais additionnels</label>

                            <input type="number" id="frais-additionnels" placeholder="0 FCFA" class="form-input">

                        </div>

                        <div class="form-group">

                            <label for="type-frais">Type de frais</label>

                            <select id="type-frais" class="form-input">
                                <option value="">Sélectionner un type</option>
                                <option value="radar">Radar / Amende</option>
                                <option value="carburant">Carburant supplémentaire</option>
                                <option value="nettoyage">Frais de nettoyage</option>
                                <option value="degradation">Dégradation</option>
                                <option value="autre">Autre</option>
                            </select>

                        </div>

                        <button class="btn-save-retour">
                            <span>✅</span> Enregistrer le retour
                        </button>

                    </div>

                </div>


            </div>



        </main>



    </div>


</body>
</html>