<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tekfutura - Espace Learning</title>
    <style>
    	.user-menu{
            position:relative;
        }

        .account-icon{
            width:28px;
        }
        .account-btn{
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .account-icon{
            width: 24px;
            height: 24px;
        }
        .dropdown-menu{
            position:absolute;
            top:100%;
            right:0;
            background:white;
            border:1px solid #ddd;
            width:180px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);

            opacity:0;
            visibility:hidden;
            transform:translateY(10px);
            transition:0.2s;
        }

        .dropdown-menu a{
            display:block;
            padding:10px 15px;
            text-decoration:none;
            color:#333;
        }

        .dropdown-menu a:hover{
            background:#f5f5f5;
        }

        /* hover */
        .user-menu:hover .dropdown-menu{
            opacity:1;
            visibility:visible;
            transform:translateY(0);
        }
    </style>
</head>
<body>
    <?php
    $current_user = wp_get_current_user();

    $first_name = $current_user->first_name;
    $last_name  = $current_user->last_name;
    ?>
    <header class="header">
        <div class="logo">
			<img src="<?= bloginfo('template_url');?>/img/logo.svg" alt="Tekfutura">
		</div>
        <nav class="nav">
            <div class="user-menu">
                <a href="#" class="account-btn">
                    <img src="<?= bloginfo('template_url');?>/img/account_circle.svg" class="account-icon" alt="Tekfutura"> Bonjour <?= $last_name ?> <?= $first_name ?>
                </a>
                <div class="dropdown-menu">
                    <a href="/logout/">Déconnexion</a>
                    <a href="/account/password">Modifier mot de passe</a>
                </div>
            </div>
        </nav>
    </header>