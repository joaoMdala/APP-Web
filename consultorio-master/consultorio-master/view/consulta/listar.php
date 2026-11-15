<?php
use App\Consulta;

include('../includes/cabecalho.php');
include('../includes/menu.php');

$consultas = Consulta::listar();
$exibir = function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
};
?>
<main class="container">
    <h1 class="text-center">Lista de Consultas</h1>
    <div class="text-end my-2">
        <a href="/consultorio/view/consulta/cadastrar.php" class="btn btn-success">Nova Consulta</a>
    </div>
    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>Paciente</th>
                <th>Dentista</th>
                <th>Data e hora</th>
                <th>Valor total</th>
                <th>Valor pago</th>
                <th>Forma de pagamento</th>
                <th>Procedimentos realizados</th>
                <th>Procedimentos a realizar</th>
                <th>Descrição</th>
                <th>Medicação</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($consultas as $consulta) { ?>
                <tr>
                    <td><?= $exibir($consulta->paciente_nome) ?></td>
                    <td><?= $exibir($consulta->dentista_nome) ?></td>
                    <td><?= $exibir(date('d/m/Y H:i', strtotime($consulta->data_hora))) ?></td>
                    <td><?= $exibir($consulta->valor_total) ?></td>
                    <td><?= $exibir($consulta->valor_pago) ?></td>
                    <td><?= $exibir($consulta->forma_pagamento) ?></td>
                    <td><?= $exibir($consulta->procedimentos_realizados) ?></td>
                    <td><?= $exibir($consulta->procedimentos_arealizar) ?></td>
                    <td><?= $exibir($consulta->descricao) ?></td>
                    <td><?= $exibir($consulta->medicacao) ?></td>
                    <td><a href="editar.php?id=<?= (int) $consulta->id ?>" class="btn btn-primary">Alterar</a></td>
                    <td><a href="/consultorio/action/action_consulta.php?action=excluir&id=<?= (int) $consulta->id ?>" class="btn btn-danger" onclick="return confirm('Deseja excluir esta consulta?')">Excluir</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="pb-5"></div>
</main>
<?php include('../includes/rodape.php'); ?>
