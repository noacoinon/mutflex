<?php
namespace objet;

class TemplateLogin
{
    public static function render($error, $username, $password)
    {?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Mutflix</title>
            <link rel="stylesheet" href="./../pages/global.css">
            <link rel="stylesheet" href="./../pages/main.css">
            <link rel="stylesheet" href="./../pages/login.css">
        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?>
            </header>
            <div id='form'>
                <div id="back_button" onclick="location.href = '../../pagesPrincipales/index.php';">
                    <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path fill="#ffffff" d="M224 480h640a32 32 0 1 1 0 64H224a32 32 0 0 1 0-64z"></path><path fill="#ffffff" d="m237.248 512 265.408 265.344a32 32 0 0 1-45.312 45.312l-288-288a32 32 0 0 1 0-45.312l288-288a32 32 0 1 1 45.312 45.312L237.248 512z"></path></g></svg>
                </div>

                <form id="login" action="./../Verif/loginVerif.php" method="post">
                    <div id="input_login">
                        <input type="text" placeholder="Username" name='username' value='<?php echo $username ?>'>
                        <input type="password" placeholder="Password" name='password' value='<?php echo $password ?>'>
                    </div>
                    <div id="button_login_div">
                        <button type="submit">connexion</button>
                    </div>
                </form>
                <div id="error_form_div">
                    <p id="error-form"><?php echo $error ?></p>
                </div>
            </div>
            <script>
                const PWD_MIN_LEN = 3

                document.addEventListener('DOMContentLoaded', function (){

                    let message = document.getElementById("error-form")

                    // récupération du formulaire
                    let form = document.getElementById("login")
                    
                    // enregistrement dans le gestionnaire d'évènements 'submit'
                    form.addEventListener('submit', function (event){

                        // on bloque le comportement par défaut (l'envoi automatique)
                        event.preventDefault()

                        // on procède aux vérifications
                        if(form.username.value == ""){
                            message.innerHTML = "Le username ne doit pas être vide !"
                        }else if(form.password.value.length < PWD_MIN_LEN){
                            message.innerHTML = "Le mot de passe doit avoir au moins " + PWD_MIN_LEN + " caractères !"
                        }else{
                            // les champs sont ok : on peut soumettre le formulaire
                            form.submit()
                            message.innerHTML = ""
                        }

                    })
                })
            </script>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
        </body>
        </html>
        <?php
    }

    public static function renderWithout()
    {?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Mutflix</title>
            <link rel="stylesheet" href="./../pages/global.css">
            <link rel="stylesheet" href="./../pages/main.css">
            <link rel="stylesheet" href="./../pages/login.css">
        </head>
        <body>
            <header>
                <?php include "./../pages/headerSerie.php" ?>
            </header>
            <div id='form'>
                <div id="back_button" onclick="location.href = '../../pagesPrincipales/index.php';">
                    <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path fill="#ffffff" d="M224 480h640a32 32 0 1 1 0 64H224a32 32 0 0 1 0-64z"></path><path fill="#ffffff" d="m237.248 512 265.408 265.344a32 32 0 0 1-45.312 45.312l-288-288a32 32 0 0 1 0-45.312l288-288a32 32 0 1 1 45.312 45.312L237.248 512z"></path></g></svg>
                </div>

                <form id="login" action="./../Verif/loginVerif.php" method="post">

                    <div id="input_login">
                        <input type="text" placeholder="Username" name='username'>
                        <input type="password" placeholder="Password" name='password'>
                    </div>    
                    <div id="button_login_div">
                        <button type="submit">Connexion</button>
                    </div>
                </form>
                <div id="error_form_div">
                    <p id="error-form"></p>
                </div>

            </div>
            <script>
                const PWD_MIN_LEN = 3

                document.addEventListener('DOMContentLoaded', function (){

                    let message = document.getElementById("error-form")

                    // récupération du formulaire
                    let form = document.getElementById("login")
                    
                    // enregistrement dans le gestionnaire d'évènements 'submit'
                    form.addEventListener('submit', function (event){

                        // on bloque le comportement par défaut (l'envoi automatique)
                        event.preventDefault()

                        // on procède aux vérifications
                        if(form.username.value == ""){
                            message.innerHTML = "Le username ne doit pas être vide !"
                        }else if(form.password.value.length < PWD_MIN_LEN){
                            message.innerHTML = "Le mot de passe doit avoir au moins " + PWD_MIN_LEN + " caractères !"
                        }else{
                            // les champs sont ok : on peut soumettre le formulaire
                            form.submit()
                            message.innerHTML = ""
                        }

                    })
                })
            </script>
            <footer>
                <?php include "./../pages/footer.php" ?>
            </footer>
        </body>
        </html>
        <?php
    }
}
?>