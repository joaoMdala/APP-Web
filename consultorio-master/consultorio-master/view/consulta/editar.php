<?php
use App\Consulta;
use App\Funcionario;
use App\Paciente;

include_once('../../vendor/autoload.php');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$consulta = Consulta::buscarPorId($id);
if (!$consulta) {
    header('location: /consultorio/view/consulta/listar.php');
    exit;
}
$pacientes = Paciente::listar('', 'nome', '');
$dentistas = Funcionario::listar("perfil = 'dentista'", 'nome', '');
$formasPagamento = ['DINHEIRO', 'PIX', 'CARTÃO DE DEBITO', 'CARTÃO DE CREDITO'];
$dataHora = date('Y-m-d\TH:i', strtotime($consulta->data_hora));

include('../includes/cabecalho.php');
include('../includes/menu.php');
?>
<main class="container">
    <h1>Alterar Consulta</h1>
    <form method="POST" action="/consultorio/action/action_consulta.php?action=alterar&id=<?= $id ?>">
        <label for="paciente_id">Paciente *:</label>
        <select id="paciente_id" name="paciente_id" class="form-select" required>
            <option value="">Selecione</option>
            <?php foreach ($pacientes as $paciente) { ?>
                <option value="<?= (int) $paciente->id ?>" <?= (int) $consulta->paciente_id === (int) $paciente->id ? 'selected' : '' ?>><?= htmlspecialchars($paciente->nome, ENT_QUOTES, 'UTF-8') ?></option>
            <?php } ?>
        </select>

        <label for="dentista_id">Dentista *:</label>
        <select id="dentista_id" name="dentista_id" class="form-select" required>
            <option value="">Selecione</option>
            <?php foreach ($dentistas as $dentista) { ?>
                <option value="<?= (int) $dentista->id ?>" <?= (int) $consulta->dentista_id === (int) $dentista->id ? 'selected' : '' ?>><?= htmlspecialchars($dentista->nome, ENT_QUOTES, 'UTF-8') ?></option>
            <?php } ?>
        </select>

        <label for="data_hora">Data e hora *:</label>
        <input id="data_hora" name="data_hora" type="datetime-local" value="<?= htmlspecialchars($dataHora, ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
        <label for="valor_total">Valor total *:</label>
        <input id="valor_total" name="valor_total" type="number" min="0" step="0.01" value="<?= htmlspecialchars($consulta->valor_total, ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
        <label for="valor_pago">Valor pago *:</label>
        <input id="valor_pago" name="valor_pago" type="number" min="0" step="0.01" value="<?= htmlspecialchars($consulta->valor_pago, ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
        <label for="forma_pagamento">Forma de pagamento *:</label>
        <select id="forma_pagamento" name="forma_pagamento" class="form-select" required>
            <option value="">Selecione</option>
            <?php foreach ($formasPagamento as $formaPagamento) { ?>
                <option value="<?= htmlspecialchars($formaPagamento, ENT_QUOTES, 'UTF-8') ?>" <?= $consulta->forma_pagamento === $formaPagamento ? 'selected' : '' ?>><?= htmlspecialchars($formaPagamento, ENT_QUOTES, 'UTF-8') ?></option>
            <?php } ?>
        </select>
        <label for="procedimentos_realizados">Procedimentos realizados:</label>
        <input id="procedimentos_realizados" name="procedimentos_realizados" type="text" maxlength="255" value="<?= htmlspecialchars($consulta->procedimentos_realizados, ENT_QUOTES, 'UTF-8') ?>" class="form-control">
        <label for="procedimentos_arealizar">Procedimentos a realizar:</label>
        <input id="procedimentos_arealizar" name="procedimentos_arealizar" type="text" maxlength="255" value="<?= htmlspecialchars($consulta->procedimentos_arealizar, ENT_QUOTES, 'UTF-8') ?>" class="form-control">
        <label for="descricao">Descrição:</label>
        <input id="descricao" name="descricao" type="text" maxlength="255" value="<?= htmlspecialchars($consulta->descricao, ENT_QUOTES, 'UTF-8') ?>" class="form-control">
        <label for="medicacao">Medicação:</label>
        <input id="medicacao" name="medicacao" type="text" maxlength="255" value="<?= htmlspecialchars($consulta->medicacao, ENT_QUOTES, 'UTF-8') ?>" class="form-control">
        <input type="submit" value="Alterar" class="btn btn-primary mt-3">
    </form>
    <div class="pb-5"></div>
</main>
<?php include('../includes/rodape.php'); ?>
