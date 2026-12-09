<?php
// Recebe o formulário e envia para o e-mail do Vicente.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['site'])) { header('Location: /'); exit; }
$nome = trim(strip_tags($_POST['nome'] ?? ''));
$email = trim($_POST['email'] ?? '');
$msg = trim(strip_tags($_POST['mensagem'] ?? ''));
if ($nome === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { header('Location: /?erro=1#contato'); exit; }
$nome = str_replace(["\r","\n"], ' ', $nome);
$to = 'vicente@carrari.com.br';
$subject = '=?UTF-8?B?' . base64_encode('Contato pelo site: ' . $nome) . '?=';
$body = "Nome: $nome\nE-mail: $email\n\n$msg\n";
$headers = "From: site@carrari.com.br\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok = mail($to, $subject, $body, $headers);
header('Location: /?' . ($ok ? 'enviado=1' : 'erro=1') . '#contato');
