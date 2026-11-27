<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'Веб-опитування') ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .nav { max-width: 960px; margin: 0 auto 15px; }
        .nav a { text-decoration: none; color: #0066cc; font-weight: bold; margin-right: 18px; }
        .nav a:hover { text-decoration: underline; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="email"], select, textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .inline-label { font-weight: normal; display: inline-block; margin-right: 12px; }
        .btn { background: #0066cc; color: #fff; border: none; padding: 9px 16px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn:hover { opacity: 0.9; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f1f3f5; }
        code { background: #f1f3f5; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="nav">
    <a href="survey.php">Анкета</a>
    <a href="admin.php">Усі відповіді (admin.php)</a>
</div>
<div class="container">