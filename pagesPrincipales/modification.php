<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutflex</title>
    <link rel="stylesheet" href="../pages/modification.css">
    <link rel="stylesheet" href="../pages/main.css">
    <link rel="stylesheet" href="../pages/global.css">
</head>
<body>
    <header>
        <?php include "../pages/headerAdminSerie.php" ?>
    </header>
    <div id="modif-button">
    <h1>Work In Progress</h1>
    <form name="suppresseur" action="" method="post">
        <label name="type">Type</label>
        <select name="type">
            <option value="serie">Serie</option>
            <option value="saison">Saison</option>
            <option value="episode">Episode</option>
            <option value="acteur">Acteur</option>
            <option value="realisateur">Realisateur</option>
            <option value="tag">Tag</option>
        </select>
        <label name="id">Objet</label>
        <select name="id[]" multiple>
            <option value="">

            </option>
        </select>
    </form>
    </div>
    <footer>
        <?php include "../pages/footer.php" ?>
    </footer>
</body>
</html>