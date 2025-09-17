<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Formulário Simples</title>
<style>
    body{
        display:flex;
        justify-content:center;
        align-items:center;
        background-color: #040429ff;
    }
.container{
    background-color: #191970;
  height: 900px;
  width: 900px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color:white;
  border-radius:30px;
  
}

input{
    border-radius:20px;
    height:50px;
    margin:10px;
}
button{
    border-radius:10px;
}
</style>

</head>
<body>

<div class="container">
    <h1> Preencha o Formulário</h1>
    <form action="receber.php" method="post">
        <label for="nome"><h1>Nome:</h1></label><br>
    
        <br><input type="text" id="nome" name="nome" required ><br><br>

        <label for="email"><h1>E-mail</h1></label><br>
        <br><input type="email" id="email" name="email" required > <br> <br>

        <label for="idade"><h1>Idade</h1></label><br>
        <br><input type="number" id="idade" name="idade" min="0" required ><br> <br>

        <button  >Enviar</button>
    </form>
</div>
</body>
</html>
