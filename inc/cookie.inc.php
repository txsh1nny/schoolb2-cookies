<?php

$visitCounter = 0;


if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int)$_COOKIE['visitCounter'];
}


$visitCounter++;


$lastVisit = "";
if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date("d.m.Y H:i:s", (int)$_COOKIE['lastVisit']);
}


if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('visitCounter', $visitCounter, time() + 60 * 60 * 24 * 30); // 30 дней
    setcookie('lastVisit', time(), time() + 60 * 60 * 24 * 30);
}
?>

<h2>
    <?php if ($visitCounter <= 1): ?>
        Спасибо, что зашли на огонек 😊
    <?php else: ?>
        Вы зашли к нам <?= $visitCounter ?> раз(а).<br>
        Последнее посещение: <?= $lastVisit ?>
    <?php endif; ?>
</h2>
