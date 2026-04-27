<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
    <style>
        .container{
            max-width: 1200px;
            margin: 0 auto;
        }
        .imagens{
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
        }
        figure{
            width: 300px;
            background-color: #d6d4d4;
            border: solid 1px #1a1919;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            img{
                margin: 15px auto;
                width: 90%;
                border-radius: 10px;
            }
            figcaption{
                text-align: center;
                font-size: 34px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" style="width: 18rem;">
            <img src="https://admin.archshop.com.br/uploads/001_74a8adcf23.jpg" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                <a href="#" class="btn btn-primary">Go somewhere</a>
            </div>
        </div>
        <div class="imagens">
            <?php
                require 'dados_imagens.php';
                foreach ($imagens as $imagem) {
                    echo "
                        <figure>
                            <img src='{$imagem['img']}' title='{$imagem['descricao']}'>
                            <figcaption>{$imagem['titulo']}</figcaption>
                        </figure>
                    ";
                }
            ?>
        </div>
    </div>
</body>
</html>