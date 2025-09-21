<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        button{
            border-radius: 50px;
            border: blue 4px solid;
            width: 10rem; 
            height: 5rem;
            margin: 2rem;
            background-color: rgb(216, 216, 250);
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        a{
            text-decoration: none;
            color: black;
        }
        .text{
            font-size: 150%;
            font-weight: bold;
            font-size: 250%;
        }
        .choice{
            border: 1px solid black;
            width: 99vw;
            height: 97vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

    </style>
</head>
<body>
    <div class="choice">
        <button><div class="text"><a href="ADMIN_UI_with php/index.php">Admin</a></div></button>
        <button><div class="text"><a href="USER_UI_with_php/index.php">User</a></div></button>
    </div>
    
</body>
</html>