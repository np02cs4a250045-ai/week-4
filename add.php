<?php
declare(strict_types=1);
require __DIR__ . '/connect.php';
function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$title = '';
$description = '';
$category = '';
$errors = [];
$imageName = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Enter a title of 1 to 150 characters.';
    if ($description === '' || mb_strlen($description) > 5000) $errors[] = 'Enter a description of up to 5,000 characters.';
    if ($category === '' || mb_strlen($category) > 80) $errors[] = 'Enter a subject area of 1 to 80 characters.';
    $file = $_FILES['file'] ?? null;
    $mime = null;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) $errors[] = 'The upload failed. Please try again.';
        elseif ($file['size'] > 2 * 1024 * 1024) $errors[] = 'Image files must be 2 MB or smaller.';
        else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) { $errors[] = 'Choose a JPG, PNG or WEBP image.'; $mime = null; }
        }
    }
    if (!$errors && $mime !== null) {
        $imageName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $imageName)) { $errors[] = 'The image could not be saved.'; $imageName = null; }
    }
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO LearningResource (ResourceTitle, ResourceDescription, Category, ResourceImage) VALUES (:title, :description, :category, :image)');
            $stmt->execute(['title' => $title, 'description' => $description, 'category' => $category, 'image' => $imageName]);
            header('Location: index.php'); exit;
        } catch (PDOException $e) {
            if ($imageName !== null && is_file(__DIR__ . '/uploads/' . $imageName)) unlink(__DIR__ . '/uploads/' . $imageName);
            error_log($e->getMessage()); $errors[] = 'The resource could not be saved. Please try again.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Add a resource — Northstar</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<div class="announcement"><span class="announcement-dot"></span> YOUR NEXT CHAPTER STARTS HERE</div><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">N<span>✳</span></span><span class="brand-name">northstar<span class="brand-period">.</span><small>LEARNING STUDIO</small></span></a><nav class="main-nav"><a href="index.php">Home</a><a href="index.php#library">Library</a><a href="index.php#about">About</a></nav><a class="header-cta" href="index.php">Back to library <span>↗</span></a></header>
<main class="form-page page-wrap"><p class="eyebrow"><span class="eyebrow-line"></span> GROW THE COLLECTION</p><h1>Add a <em>resource.</em></h1><p class="form-intro">Share a useful course, guide or idea with curious learners.</p><?php if ($errors): ?><div class="error-box" role="alert"><strong>Please check these details:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form class="resource-form" method="post" enctype="multipart/form-data"><label>Resource title<input name="title" maxlength="150" required value="<?= h($title) ?>"></label><label>Subject area<input name="category" maxlength="80" required placeholder="e.g. Computer Science" value="<?= h($category) ?>"></label><label>Description<textarea name="description" rows="5" maxlength="5000" required><?= h($description) ?></textarea></label><label>Image <small>JPG, PNG or WEBP · maximum 2 MB</small><input type="file" name="file" accept="image/jpeg,image/png,image/webp"></label><div class="form-actions"><button class="button button-dark" type="submit">Save resource <span>↗</span></button><a class="text-link" href="index.php">Cancel</a></div></form></main><footer class="site-footer"><div class="page-wrap footer-bottom"><span>© 2026 NORTHSTAR LEARNING STUDIO</span><span>BUILT WITH PHP & MYSQL</span></div></footer></body></html>
