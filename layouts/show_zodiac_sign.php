<?php 
include('header.php');

if (!isset($_POST['data_nascimento']) || empty($_POST['data_nascimento'])) {
    echo "<p>Data de nascimento não informada!</p> <a href='index.php'>Voltar</a>";
    exit;
}

$data_nascimento = DateTime::createFromFormat('Y-m-d', $_POST['data_nascimento']);
if (!$data_nascimento) {
    echo "<p>Data inválida!</p> <a href='index.php'>Voltar</a>";
    exit;
}

if (!file_exists('signos.xml')) {
    echo "<p>Erro: Arquivo signos.xml não encontrado!</p>";
    echo "<p>Verifique se o arquivo está na mesma pasta que este script.</p>";
    echo "<a href='index.php' class='btn btn-secondary'>Voltar</a>";
    exit;
}

$signos = simplexml_load_file('signos.xml');

if ($signos === false) {
    echo "<p>Erro ao carregar o arquivo XML!</p>";
    echo "<a href='index.php' class='btn btn-secondary'>Voltar</a>";
    exit;
}

function verificar_signo($date, $inicio, $fim) {
    $ano = $date->format('Y');

    $data_inicio = DateTime::createFromFormat('d/m/Y', $inicio . '/' . $ano);
    $data_fim = DateTime::createFromFormat('d/m/Y', $fim . '/' . $ano);
    
    if (!$data_inicio || !$data_fim) {
        return false;
    }

    if ($data_fim < $data_inicio) {
        $data_fim->modify('+1 year');
    }
    
    return ($date >= $data_inicio && $date <= $data_fim);
}

$signo_encontrado = null;

foreach ($signos->signo as $signo) {
    if (verificar_signo($data_nascimento, (string)$signo->dataInicio, (string)$signo->dataFim)) {
        $signo_encontrado = $signo;
        break;
    }
}

echo "<!-- DEBUG: Data informada: " . $_POST['data_nascimento'] . " -->";
echo "<!-- DEBUG: Signos encontrados: " . count($signos->signo) . " -->";
?>
<body>
    <div class="container-fluid main-container mt-4 d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <div class="content-wrapper text-center p-5" style="background-color: white; border-radius: 15px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); max-width: 500px;">
            <?php if ($signo_encontrado): ?>
                <h1 class="text-primary mb-4">Seu signo é: <?= htmlspecialchars($signo_encontrado->signoNome) ?></h1>
                <p class="text-muted mb-5"><?= htmlspecialchars($signo_encontrado->descricao) ?></p>
            <?php else: ?>
                <p class="text-danger mb-5">Não foi possível encontrar um signo para a data <?= htmlspecialchars($_POST['data_nascimento']) ?>.</p>
                <p class="text-muted small">Verifique se a data está no formato correto (AAAA-MM-DD).</p>
            <?php endif; ?>
            <a href='index.php' class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</body>