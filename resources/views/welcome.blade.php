<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Covoit Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .header, .footer { background-color: #90ee90; text-align: center; padding: 15px; }
        .container { padding: 20px; min-height: 400px; max-width: 800px; margin: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .btn-voir { background-color: #20b2aa; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .info-box { border: 1px dashed #333; padding: 15px; margin: 10px 0; }
        .status-box { background-color: #f9f9f9; padding: 10px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header"><h1>Covoit Application</h1></div>
    <div class="container">@yield('content')</div>
    <div class="footer"><p>Site développé par les BUT2</p></div>
</body>
</html>