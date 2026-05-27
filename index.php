<?php
if ($_SERVER['REQUEST_METHOD'] == "POST"){
   
   $NOME = $_POST ["nome"] ?? "";
   $IDADE = $_POST ["idade"] ?? "";
   $FRUTA = $_POST ["fruta"] ?? "";
   echo "o meu nome é $NOME tenho $IDADE anos e gosto muito de $FRUTA";
}
?>


<form method="POST">
   <input type="text" name="nome" placeholder="Digite seu nome">
   <input type="text" name="idade" placeholder="Digite sua idade">
   <input type="text" name="fruta" placeholder="Digite sua fruta">
   <button>
     enviar
   </button>
</form>

