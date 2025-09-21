<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background-image: url(background.jpg); background-size: cover; background-attachment: fixed; bacground-repeat: no-repeat;">
    <div style="background-color: #075E54;">

    <text style="font-size: 30px; font-weight: bold; margin: 200px 0px 200px 550px; color: white;">
        Chat Page Tian
    </text>
    </div>

    <div style="width: 300px; height: 300px; overflow-y:scroll; border: 1px solid #000; margin-left: 500px; margin-top: 20px; background-color: #fff; padding: 20px;">
        <?php include "fetch.php"; ?>
    </div>

    <div>
        <form action="send.php" method="POST">
            <input type="text" name="Nama" placeholder="Nama anda" style="width: 200px; height: 23px; margin-left: 500px; margin-top: 20px;">
    </div>


    <div style="margin-left: 500px; margin-top: 20px;">
        <input type="textarea" name="Chat" placeholder="Ketik pesan le..." style="width: 200px; height: 30px;">
        <button style="width: 60px; height: 35px;">Send</button>
        </form>
    </div>
    
</body>
</html>