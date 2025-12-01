<?php

$Image_src = "red.jpg";
$imgProduto = "";




//Banco

 $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

 if ( isset ( $_POST["pesquisar"] ) ) {

        $resultadoQuery = $mysqli->query("select * from dsnoite.tb_black_friday where dt_inicio <= now() and dt_fim >= now()");
        if($resultadoQuery){
            if ($resultadoQuery->num_rows > 0 ){
                $Image_src = "azul.jpg";
            } else{

                 $Image_src = "red.jpg";
            }
        }
    }
        
     

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> E-commerce</title>



</head>
<body>

<table>

<?php
        
        $resultadoQuery = $mysqli->query("select * from dsnoite.tb_produto where codigo = '$codigo'");
        if($resultadoQuery){
            if ($resultadoQuery->num_rows > 0 ){
                $linha = $resultadoQuery->fetch_assoc();       
                $descricaoProduto = $linha['descricao'];
                $precoProduto = $linha['preco'];
                $codigo = $linha['codigo']; 
                $imgProduto = $linha['img_local']; 

                echo "<img src='$imgProduto', width='100' heigth='100'>";


                echo"";


                echo"";


                echo"";

                echo"";

                echo"";




                
            }
        
        }  




    ?>






</table>




    <br><br>
</body>

<footer> <img src=" <?php echo $Image_src ?>" > </footer>
</html>