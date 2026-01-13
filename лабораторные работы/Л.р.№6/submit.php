<?php
// submit.php — простая обработка формы из Zadanie6.html
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
  <TITLE>Результат отправки формы</TITLE>
  <META charset="utf-8">
</HEAD>
<BODY BGCOLOR="#F4F4F4" TEXT="#222222">
  <H1 ALIGN="center">Форма успешно отправлена</H1>
  <HR>
  <?php
    $name    = isset($_POST['name'])    ? htmlspecialchars($_POST['name'])    : '';
    $email   = isset($_POST['email'])   ? htmlspecialchars($_POST['email'])   : '';
    $topic   = isset($_POST['topic'])   ? htmlspecialchars($_POST['topic'])   : '';
    $message = isset($_POST['message']) ? nl2br(htmlspecialchars($_POST['message'])) : '';
  ?>
  <P><B>Имя:</B> <?php echo $name; ?></P>
  <P><B>E‑mail:</B> <?php echo $email; ?></P>
  <P><B>Тема:</B> <?php echo $topic; ?></P>
  <P><B>Сообщение:</B><BR><?php echo $message; ?></P>
  <HR>
  <P><A HREF="Zadanie6.html">Вернуться к форме</A></P>
</BODY>
</HTML>
