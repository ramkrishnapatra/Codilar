<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Register From</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            width: 100vw;
            background-color: aqua;
            padding: 4vw;
            height: 100vh;
        }

        h1 {
            font-size: 2em;
            display: block;
            text-align: center;
            padding-bottom:10px;
        }
        
        p {
            display: block;
            text-align: center;
            font-size: 20px;
            padding-bottom:10px;
        }

        input {
            width: 50vw;
            margin: 11px;
            padding: 7px;
            border: 2px solid black;
            border-radius: 5px;
            font-size: 15px;
            outline: none;
            display: block;

        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .btn {
            color: white;
            background: purple;
            padding: 8px 12px;
            font-size: 20px;
            border: 2px solid white;
            border-radius: 14px;
            cursor: pointer;
            margin-top:10px;
        }
        
        @media screen  and (max-width:480px){
            input{
                width: 90vw;
            }
            
        }
        @media screen  and (min-width:480px) and (max-width:1024px){
            input{
                width: 70vw;
            }
            .container{
                padding-top:20vh
            }
        }

        
    </style>
</head>

<body>
    <div class="container">
        <h1>Register Form</h1>
        <p>Enter Your Detail </p>
        <form action="registerHandler.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter Your Name">
            <input type="email" name="email" id="email" placeholder="Enter Your Email">
            <input type="phone" name="phone" id="phone" placeholder="Enter Your Phone Number">
            <input type="password" name="password" id="password" placeholder="Enter Your Password">
            
            <button class="btn">Submit</button>

        </form>
    </div>
</body>


</html>