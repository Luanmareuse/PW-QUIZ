<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Quiz</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card p-4">

<h3 class="text-center mb-3">Quiz de Programação</h3>

<form action="result.php" method="POST">

<label class="form-label">Participante</label>

<input type="text" name="participante" class="form-control" required>

<button type="submit" name="iniciar" class="btn btn-success w-100 mt-3">
Iniciar
</button>

</form>

<hr>

<h5 class="text-center">Ranking</h5>

<?php
$arq = "ranking.txt";

if(file_exists($arq)){

    $linhas = file($arq, FILE_IGNORE_NEW_LINES);

    $rank = [];

    foreach($linhas as $l){

        $p = explode("|",$l);

        $rank[] = [
            "nome" => $p[0],
            "pts" => $p[1]
        ];
    }

    usort($rank, function($a,$b){
        return $b["pts"] - $a["pts"];
    });

    for($i=0; $i<count($rank) && $i<10; $i++){

        echo "<p class='mb-1'>";
        echo ($i+1)."º - ".$rank[$i]["nome"]." - ".$rank[$i]["pts"]."/10";
        echo "</p>";
    }

}else{
    echo "<p class='text-center'>Sem ranking ainda</p>";
}
?>

</div>

</div>

</body>
</html>