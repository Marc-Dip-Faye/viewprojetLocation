<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>

    <link rel="stylesheet" href="/css/administrateur/dashboard.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="breadcrumb">
            <span>Dashboard</span>
            <span>/</span>
            <strong>Administrateur</strong>
        </div>


        <div class="profile">

            <img src="profil.jpg" alt="Photo profil">

            <span>Marc</span>
<!--  -->
        </div>

    </header>


    <div class="container">


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <h2>Admin</h2>

            <nav>

                <a href="#" class="active">
                    Gérer mes véhicules
                </a>

            </nav>

        </aside>



        <!-- CONTENU PRINCIPAL -->
        <main class="content">


            <div class="page-header">

                <h1>Liste des véhicules</h1>


                <button class="btn-add">

                    <span>+</span>
                    Ajouter un véhicule

                </button>


            </div>




            <!-- TABLEAU -->

            <div class="table-container">

                <table>


                    <thead>

                        <tr>

                            <th>Marque</th>

                            <th>Modèle</th>

                            <th>Année</th>

                            <th>Prix journalier</th>

                            <th>Statut</th>

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>


                        <tr>

                            <td>Toyota</td>

                            <td>Yaris</td>

                            <td>2024</td>

                            <td>15 000 FCFA</td>

                            <td>
                                <span class="status disponible">
                                    Disponible
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>


                        </tr>



                        <tr>

                            <td>Peugeot</td>

                            <td>3008 GT</td>

                            <td>2023</td>

                            <td>45 000 FCFA</td>


                            <td>
                                <span class="status location">
                                    Loué
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>

                        </tr>
                        
                        <tr>

                            <td>Mercedes</td>

                            <td>Classe C 220d</td>

                            <td>2024</td>

                            <td>75 000 FCFA</td>


                            <td>
                                <span class="status disponible">
                                    Disponible
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>

                        </tr>
                        
                        <tr>

                            <td>Renault</td>

                            <td>Clio V</td>

                            <td>2023</td>

                            <td>18 000 FCFA</td>


                            <td>
                                <span class="status location">
                                    Loué
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>

                        </tr>
                        
                        <tr>

                            <td>Land Rover</td>

                            <td>Range Rover Sport</td>

                            <td>2024</td>

                            <td>120 000 FCFA</td>


                            <td>
                                <span class="status disponible">
                                    Disponible
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>

                        </tr>
                        
                        <tr>

                            <td>Volkswagen</td>

                            <td>Tiguan</td>

                            <td>2023</td>

                            <td>38 000 FCFA</td>


                            <td>
                                <span class="status location">
                                    Loué
                                </span>
                            </td>


                            <td>

                                <button class="btn-edit">
                                    Modifier
                                </button>


                                <button class="btn-delete">
                                    Retirer
                                </button>

                            </td>

                        </tr>


                    </tbody>


                </table>


            </div>



        </main>



    </div>


</body>
</html>