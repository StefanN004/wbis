<html>

    <head>
        <title>FoodApp</title>
        <meta charset="utf8">
        <link rel="stylesheet" href="<?= DIR_PUBLIC_CSS ?>style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="<?= DIR_PUBLIC_JS ?>script.js"></script>
    </head>

    <body>
        <above-header>
            <logo>
                <a href="?module=home">
                    Food<span>App</span>
                </a>
            </logo>
            <user-buttons>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="?module=login" class='button-primary green'>Login</a>
                    <a href="?module=register" class='button-primary green'>Register</a>
                <?php else: ?>
                    <a href="?module=user-profile" class="button-primary green">Profile</a>
                    <a href="?module=logout" class="button-primary gray">Logout</a>
                <?php endif; ?>
            </user-buttons>
        </above-header>
        <header>
            
        </header>
       