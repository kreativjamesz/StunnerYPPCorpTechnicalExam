<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Technical Exam'; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
                <h1><?php echo APP_NAME; ?></h1>
                <div>
                    <a href="/" style="color: white; text-decoration: none; margin-right: 15px;">Home</a>
                    <a href="/music" style="color: white; text-decoration: none;">Music</a>
                </div>
            </div>
        </nav>
    </header>
    <main class="container">
