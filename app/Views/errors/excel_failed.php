<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title><?= getenv('APP_TITLE'); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
    </style>
</head>

<body>

    <h3>Download gagal</h3>

    <p><?= esc($message) ?></p>

    <p>Tab ini akan ditutup dalam <span id="sec">5</span> detik...</p>

    <script>
        let s = 5;

        const timer = setInterval(() => {
            s--;
            document.getElementById('sec').textContent = s;

            if (s <= 0) {
                clearInterval(timer);
                window.close();
            }
        }, 1000);
    </script>

</body>

</html>