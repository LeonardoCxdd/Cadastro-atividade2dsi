<link rel="stylesheet" href="EstiloForms.css">
<main class="container">

<?php
echo  "Nome: ".$_POST['nome']."<br>";
echo   "Idade: ".$_POST['idade']."<br>";
echo  "Profissão: ".$_POST['profi']."<br>";
echo  "Salário: R$ ".$_POST['sal']."<br>";
echo "ExperiênciaAnterior: ".$_POST['ex']."<br>";
?>
<a href="cadastro.html" class="botao">Voltar para o formulário</a>

<style>
.botao {
    display: inline-block;
    padding: 10px 20px;
    background-color: #5d1fa3;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.botao:hover {
    background-color: #5b1ab1;
}
</style>
</main>