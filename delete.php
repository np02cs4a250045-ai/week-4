<?php
declare(strict_types=1);
require __DIR__ . '/connect.php';
function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT ResourceID, ResourceTitle, ResourceImage FROM LearningResource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]); $record = $stmt->fetch();
if (!$record) { http_response_code(404); exit('Resource not found.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM LearningResource WHERE ResourceID = :id'); $del->execute(['id' => $id]);
        if (!empty($record['ResourceImage'])) { $path = __DIR__ . '/uploads/' . basename($record['ResourceImage']); if (is_file($path)) unlink($path); }
        header('Location: index.php'); exit;
    } catch (PDOException $e) { error_log($e->getMessage()); $error = 'This resource could not be removed. Please try again.'; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Remove resource — Northstar</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<div class="announcement"><span class="announcement-dot"></span> YOUR NEXT CHAPTER STARTS HERE</div><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">N<span>✳</span></span><span class="brand-name">northstar<span class="brand-period">.</span><small>LEARNING STUDIO</small></span></a><nav class="main-nav"><a href="index.php">Home</a><a href="index.php#library">Library</a></nav><a class="header-cta" href="index.php">Back to library <span>↗</span></a></header>
<main class="form-page page-wrap"><p class="eyebrow"><span class="eyebrow-line"></span> LIBRARY EDITOR</p><h1>Remove this <em>resource?</em></h1><p class="form-intro">You are about to remove <strong><?= h($record['ResourceTitle']) ?></strong> from the library.</p><?php if ($error !== ''): ?><div class="error-box" role="alert"><?= h($error) ?></div><?php endif; ?><form class="form-actions" method="post"><button class="button button-dark danger-button" type="submit">Yes, remove it <span>↗</span></button><a class="text-link" href="index.php">Keep resource</a></form></main><footer class="site-footer"><div class="page-wrap footer-bottom"><span>© 2026 NORTHSTAR LEARNING STUDIO</span><span>BUILT WITH PHP & MYSQL</span></div></footer></body></html>
