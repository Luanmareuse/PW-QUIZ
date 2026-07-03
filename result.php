<?php
session_start();

$quiz = [
    1 => ['titulo' => 'Qual símbolo inicia variável em PHP?', 'op' => ['#','$','@','&'], 'cor' => '$'],


    2 => ['titulo' => 'Qual comando mostra texto?', 'op' => ['print','echo','write','show'], 'cor' => 'echo'],


    3 => ['titulo' => 'Função que inicia sessão?', 'op' => ['session_start()','start()','begin()','open()'], 'cor' => 'session_start()'],


    4 => ['titulo' => 'Superglobal do POST?', 'op' => ['$_GET','$_POST','$_SESSION','$_SERVER'], 'cor' => '$_POST'],


    5 => ['titulo' => 'Estrutura de repetição?', 'op' => ['if','switch','foreach','define'], 'cor' => 'foreach'],


    6 => ['titulo' => 'Inclui arquivo?', 'op' => ['include','insert','import','add'], 'cor' => 'include'],


    7 => ['titulo' => 'Verifica arquivo existe?', 'op' => ['file_exists()','exists()','check()','isfile()'], 'cor' => 'file_exists()'],


    8 => ['titulo' => 'Salva em arquivo?', 'op' => ['save()','write()','file_put_contents()','store()'], 'cor' => 'file_put_contents()'],


    9 => ['titulo' => 'Finaliza script?', 'op' => ['stop','exit()','break','end'], 'cor' => 'exit()'],


    10 => ['titulo' => 'Extensão PHP?', 'op' => ['.html','.css','.php','.js'], 'cor' => '.php']
];

/* INICIO */
if(isset($_POST['iniciar'])){
    $_SESSION['nome'] = $_POST['participante'];
    $_SESSION['p'] = 1;
    $_SESSION['pts'] = 0;
}

if(!isset($_SESSION['nome'])){
    header("Location: index.php");
    exit();
}

/* RESPOSTA */
if(isset($_POST['resp'])){
    if($_POST['resp'] == $quiz[$_SESSION['p']]['cor']){
        $_SESSION['pts']++;
    }
    $_SESSION['p']++;
}

/* FIM */
if($_SESSION['p'] > 10){

    $nome = $_SESSION['nome'];
    $pts = $_SESSION['pts'];

    $arq = "ranking.txt";

    if(file_exists($arq)){
        $l = file($arq, FILE_IGNORE_NEW_LINES);
        if(count($l) >= 10){
            unlink($arq);
        }
    }

    file_put_contents($arq, $nome."|".$pts.PHP_EOL, FILE_APPEND);

    session_destroy();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Fim</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 text-center">

<h3>Fim do Quiz</h3>

<p><b>Participante:</b> <?php echo htmlspecialchars($nome); ?></p>
<p><b>Pontos:</b> <?php echo $pts; ?>/10</p>

<a href="index.php" class="btn btn-primary">Voltar</a>

</div>

</div>

</body>
</html>

<?php exit(); }

$q = $quiz[$_SESSION['p']];
?>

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

<p><b>Nome:</b> <?php echo htmlspecialchars($_SESSION['nome']); ?></p>
<p>Pergunta <?php echo $_SESSION['p']; ?>/10</p>

<h5 class="mb-3"><?php echo $q['titulo']; ?></h5>

<form method="POST">

<?php foreach($q['op'] as $o){ ?>

<div class="form-check">
    <input class="form-check-input" type="radio" name="resp" value="<?php echo $o; ?>" required>
    <label class="form-check-label"><?php echo $o; ?></label>
</div>

<?php } ?>

<button class="btn btn-success mt-3 w-100" name="enviar_resposta">
Responder
</button>

</form>

</div>

</div>

</body>
</html>