<?php


$codigo = "";
$DataI = "";
$DataF = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $codigo = $_POST["codigo"];
    $DataI = $_POST["DataI"];
    $DataF = $_POST["DataF"];

    //conectar no banco de dados
  
    $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

    //o botão gravar foi clicado ???
    if ( isset ( $_POST["gravar"] ) ) {

        try{
        $mysqli->query("insert into dsnoite.tb_black_friday (codigo,dt_inicio, dt_fim) values('$codigo','$DataI','$DataF');");
        }catch (mysqli_sql_exception $e){
     
        
         $mysqli->query("update dsnoite.tb_black_friday set dt_inicio = '$DataI', dt_fim = '$DataF' where codigo = '$codigo");
         $codigo = "";
        

        }
        
    }

    //o botão pesquisar foi clicado ???
    if ( isset ( $_POST["pesquisar"] ) ) {

        $resultadoQuery = $mysqli->query("select * from dsnoite.tb_black_friday where codigo = '$codigo'");
        if($resultadoQuery){
            if ($resultadoQuery->num_rows > 0 ){
                $linha = $resultadoQuery->fetch_assoc();       
                $DataI = $linha['dt_inicio'];
                $DataF = $linha['dt_fim'];
                $codigo = $linha['codigo']; 
            }
        } else{
            echo "produto não cadastrado";
        }  


        //recuperar os valores e preencher a tela
        
    }

    //o botão excluir foi clicado
    if ( isset ( $_POST["excluir"] ) ) {
             
        $mysqli->query("delete from dsnoite.tb_black_friday where codigo = '$codigo'");
        //recuperar os valores e preencher a tela
        
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
</head>

<body>

    <h1 align="center">Cadastro da BlackFriday</h1>
    <br><br>

    <form method="POST">
        <table align="center">
            <tr>
                <td>
                    <label>Código funcional</label>
                </td>
                <td>
                    <input name="codigo" placeholder="Codigo funcional" required value="<?php echo $codigo; ?>"></input>
                </td>
            </tr>
            <tr>
                <td>
                    <label>Data de inicio da promoção</label>
                </td>
                <td>
                    <input name="DataI" placeholder="Data de Inicio" type = "datetime-local" value="<?php echo $DataI; ?>"></input>
                </td>
            </tr>
            <tr>
                <td>
                    <label>Data do fim da promoção</label>
                </td>
                <td>
                    <input name="DataF" placeholder="Data de Fim" type = "datetime-local" value="<?php echo $DataF; ?>"></input>
                </td>
            </tr>
            <tr>
                <td>
                    <br>
                </td>
                <td>

                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button action="submit" name='pesquisar'>Pesquisar</button>
                    <button action="submit" name='gravar'>Gravar</button>
                    <button action="submit" name='excluir'>Excluir</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>