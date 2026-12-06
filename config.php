<?php
$nome_associacao = "Associação de Moradores Jardim das Palmeiras";
$nome_curto      = "Associação Jardim das Palmeiras";
$slogan          = "Cuidando da nossa vizinhança há mais de 15 anos: organizamos assembleias, mantemos as áreas comuns e conectamos os moradores do bairro.";
$endereco        = "Rua das Palmeiras, 100 (ao lado do salão de festas)";
$horario         = "Segunda a sexta, das 14h às 18h";
$telefone        = "(00) 0000-0000";
$email           = "contato@jardimdaspalmeiras.example";
$alunos          = "João Emanuel e Ana Sofia";

$menu = [
    "index"    => ["index.php",    "Início"],
    "servicos" => ["servicos.php", "Serviços"],
    "cadastro" => ["cadastro.php", "Cadastro de Moradores"],
    "moradores" => ["moradores.php", "Moradores"],
    "contato"  => ["contato.php",  "Contato"],
];

$numeros = [
    ["312", "moradores cadastrados"],
    ["08",  "blocos residenciais"],
    ["15",  "anos de atuação"],
    ["06",  "eventos por ano"],
];

$servicos = [
    ["nome" => "Declaração de residência", "icone" => "bi-file-earmark-text", "preco" => 0,
     "descricao" => "Comprovante para bancos, escolas e órgãos públicos. Basta estar cadastrado.",
     "prazo" => "2 dias úteis", "como" => "Secretaria, com documento com foto", "disponivel" => true],

    ["nome" => "Mediação de conflitos", "icone" => "bi-people", "preco" => 0,
     "descricao" => "Conversa organizada entre vizinhos, com apoio de dois diretores voluntários.",
     "prazo" => "Até 7 dias", "como" => "Formulário de contato", "disponivel" => true],

    ["nome" => "Manutenção das áreas comuns", "icone" => "bi-tools", "preco" => 0,
     "descricao" => "Solicite reparos na praça, no parque infantil e na iluminação.",
     "prazo" => "Até 15 dias", "como" => "Formulário de contato", "disponivel" => true],

    ["nome" => "Reserva do salão de festas", "icone" => "bi-calendar-event", "preco" => 80.00,
     "descricao" => "Reserve para aniversários e reuniões de família, com valor reduzido para moradores.",
     "prazo" => "Com 10 dias de antecedência", "como" => "Secretaria", "disponivel" => false],

    ["nome" => "Assembleias", "icone" => "bi-megaphone", "preco" => 0,
     "descricao" => "Reuniões abertas para votar prioridades, prestar contas e eleger a diretoria.",
     "prazo" => "Conforme convocação", "como" => "Presencial, aberta aos moradores", "disponivel" => true],

    ["nome" => "Comunicação com o poder público", "icone" => "bi-shield-check", "preco" => 0,
     "descricao" => "Encaminhamos pedidos de obras e serviços do bairro à prefeitura.",
     "prazo" => "Conforme o pedido", "como" => "Formulário de contato", "disponivel" => true],
];

const BLOCOS     = ["A", "B", "C", "D", "E", "F", "G", "H"];
const TEMPOS     = ["menos_1_ano" => "Menos de 1 ano", "1_a_5_anos" => "1 a 5 anos", "mais_5_anos" => "Mais de 5 anos"];
const SITUACOES  = ["proprietario" => "Proprietário", "inquilino" => "Inquilino", "outro" => "Outro"];


function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, "UTF-8");
}
function classeErro(array $erros, string $campo): string {
    return isset($erros[$campo]) ? " is-invalid" : "";
}
function campoErro(array $erros, string $campo): string {
    $visivel = isset($erros[$campo]) ? " d-block" : "";
    return '<div class="invalid-feedback' . $visivel . '" id="erro_' . $campo . '">' . e($erros[$campo] ?? "") . '</div>';
}
