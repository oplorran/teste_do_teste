<?php
$page = 'contato';
$sent = false;
$error = '';
$nome = '';
$email = '';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mensagem === '') {
        $error = 'Preencha o nome, um e-mail válido e a mensagem.';
    } elseif (strlen($nome) > 160 || strlen($email) > 190 || strlen($mensagem) > 5000) {
        $error = 'A mensagem passou do tamanho permitido.';
    } else {
        require __DIR__ . '/includes/db.php';
        try {
            $stmt = db()->prepare('INSERT INTO mensagens (nome, email, mensagem) VALUES (?, ?, ?)');
            $stmt->execute([$nome, $email, $mensagem]);
            $sent = true;
            $nome = '';
            $email = '';
            $mensagem = '';
        } catch (Throwable $e) {
            $error = 'Não foi possível guardar a mensagem agora. Tente de novo em instantes.';
        }
    }
}

function campo(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?><!doctype html><html lang="pt-BR"><head><?php include 'includes/head.php'; ?></head><body><?php include 'includes/header.php'; ?>
<main><section class="page-hero"><div class="container"><span class="eyebrow">FALE COM A GENTE</span><h1>Vamos tirar sua<br><span>ideia do papel?</span></h1><p>Conte um pouco sobre seu projeto. Será um prazer conversar com você.</p></div></section>
<section class="section"><div class="container contact-grid"><div><span class="eyebrow">CONTATO</span><h2>Uma boa conversa pode ser o começo de algo grande.</h2><p class="muted">Preencha o formulário e nossa equipe entrará em contato. Sua mensagem fica registrada para retorno.</p><div class="contact-detail"><span>✉</span><div><small>E-MAIL</small><strong>oi@novaweb.com.br</strong></div></div><div class="contact-detail"><span>⌖</span><div><small>ATENDIMENTO</small><strong>Segunda a sexta, 9h às 18h</strong></div></div></div><form class="contact-form" method="post" action="contato.php"><h3>Envie sua mensagem</h3><?php if($sent): ?><div class="success">Mensagem recebida. Em breve nossa equipe entra em contato.</div><?php elseif($error !== ''): ?><div class="success" style="background:#fdecec;color:#8a3030"><?php echo campo($error); ?></div><?php endif; ?><label>Seu nome<input name="nome" required placeholder="Como podemos chamar você?" value="<?php echo campo($nome); ?>"></label><label>Seu e-mail<input type="email" name="email" required placeholder="voce@email.com" value="<?php echo campo($email); ?>"></label><label>Sobre o projeto<textarea name="mensagem" rows="5" required placeholder="Conte um pouco sobre sua ideia..."><?php echo campo($mensagem); ?></textarea></label><button class="btn" type="submit">Enviar mensagem ↗</button><small class="form-note">Ao enviar, você concorda em ser contatado sobre sua solicitação.</small></form></div></section></main><?php include 'includes/footer.php'; ?></body></html>