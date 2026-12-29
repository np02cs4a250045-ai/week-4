<?php
declare(strict_types=1);
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['category'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(r.ResourceTitle LIKE :title_search OR r.ResourceDescription LIKE :description_search)';
    $params['title_search'] = '%' . $search . '%';
    $params['description_search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.Category = :category';
    $params['category'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM LearningResource r' . $whereSql);
$count->execute($params);
$total = (int) $count->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$stmt = $pdo->prepare('SELECT r.ResourceID, r.ResourceTitle, r.ResourceDescription, r.Category, r.ResourceImage FROM LearningResource r' . $whereSql . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) $stmt->bindValue(':' . $key, $value);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();
$categories = $pdo->query('SELECT DISTINCT Category FROM LearningResource WHERE Category <> \'\' ORDER BY Category')->fetchAll(PDO::FETCH_COLUMN);
function h(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="A thoughtful collection of learning resources for curious students.">
  <title>Northstar — Resource library</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="announcement"><span class="announcement-dot"></span> YOUR NEXT CHAPTER STARTS HERE <span class="announcement-divider">/</span> WEEKLY RESOURCES, THOUGHTFULLY CURATED</div>
  <header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">N<span>✳</span></span><span class="brand-name">northstar<span class="brand-period">.</span><small>LEARNING STUDIO</small></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="#home">Home</a><a href="#library" class="active">Library</a><a href="#about">About</a></nav>
    <a class="header-cta" href="add.php">Add a resource <span>↗</span></a>
  </header>
  <main id="home">
    <section class="hero page-wrap library-hero"><div class="hero-copy"><p class="eyebrow"><span class="eyebrow-line"></span> THE STUDENT RESOURCE PLATFORM</p><h1>Make room<br>for <em>curiosity.</em></h1><p class="hero-intro">A considered collection of courses, ideas and tools to help you learn with intention — and make every study session count.</p><div class="hero-actions"><a class="button button-dark" href="#library">Explore resources <span>↘</span></a><a class="text-link" href="add.php">Contribute a resource <span>→</span></a></div><div class="hero-note"><span class="hero-note-mark">✳</span><p><strong>A library that grows with you</strong><br><span>Search, explore and save your next idea.</span></p></div></div>
      <div class="hero-art"><div class="art-label">FIELD NOTES <span>— THE ART OF LEARNING</span></div><div class="hero-illustration" aria-hidden="true"><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span><span class="book book-back">IDEAS</span><span class="book book-front">LEARN<br><b>✳</b></span><span class="leaf">✦</span></div><div class="art-stamp"><span>LEARN</span><b>✳</b><span>GROW</span></div><div class="art-caption">A little progress each day<br>adds up to remarkable results.</div></div>
    </section>
    <section class="metrics page-wrap" aria-label="Library highlights"><div><strong><?= (int) $total ?><span>+</span></strong><small>RESOURCE<?= $total === 1 ? '' : 'S' ?> IN LIBRARY</small></div><div><strong><?= count($categories) ?></strong><small>SUBJECT AREAS</small></div><div><strong>100<span>%</span></strong><small>CURATED FOR YOU</small></div><p>GOOD LEARNING ISN'T A RACE.<br><em>IT'S A PRACTICE.</em></p></section>
    <section class="library-section section-pad" id="library"><div class="page-wrap"><div class="section-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> FIND YOUR NEXT SUBJECT</p><h2>Explore the <em>library.</em></h2></div><a class="text-link" href="add.php">Add a resource <span>↗</span></a></div>
      <form class="search-panel" action="index.php" method="get"><label class="search-field"><span>SEARCH THE LIBRARY</span><input type="search" name="q" value="<?= h($search) ?>" placeholder="Try “web development”"></label><label class="filter-field"><span>SUBJECT AREA</span><select name="category"><option value="">All subjects</option><?php foreach ($categories as $category): ?><option value="<?= h((string) $category) ?>" <?= $filter === $category ? 'selected' : '' ?>><?= h((string) $category) ?></option><?php endforeach; ?></select></label><button class="button button-dark" type="submit">Find resources <span>↗</span></button><?php if ($search !== '' || $filter !== ''): ?><a class="reset-link" href="index.php">Reset</a><?php endif; ?></form>
      <div class="resource-grid"><?php if (!$resources): ?><div class="empty-state"><span>✳</span><h3>No resources found yet.</h3><p>Try another search or add a resource to the library.</p><a class="button button-dark" href="add.php">Add a resource <span>↗</span></a></div><?php endif; ?>
      <?php foreach ($resources as $i => $resource): ?><article class="resource-card"><a class="resource-image" href="edit.php?id=<?= (int) $resource['ResourceID'] ?>" aria-label="Edit <?= h($resource['ResourceTitle']) ?>"><?php if (!empty($resource['ResourceImage'])): ?><img src="uploads/<?= rawurlencode(basename($resource['ResourceImage'])) ?>" alt=""><?php else: ?><div class="placeholder-art art-<?= $i % 4 ?>"><span><?= sprintf('%02d', $i + 1) ?></span><b>✳</b></div><?php endif; ?><span class="course-arrow">↗</span></a><div class="course-meta"><span><?= h($resource['Category']) ?></span><span>FIELD NOTE <?= sprintf('%02d', (int) $resource['ResourceID']) ?></span></div><h3><?= h($resource['ResourceTitle']) ?></h3><p><?= h($resource['ResourceDescription']) ?></p><div class="card-actions"><a class="card-link" href="edit.php?id=<?= (int) $resource['ResourceID'] ?>">Edit resource <span>→</span></a><a class="subtle-link" href="delete.php?id=<?= (int) $resource['ResourceID'] ?>">Remove</a></div></article><?php endforeach; ?></div>
      <?php if ($pages > 1): ?><nav class="pagination" aria-label="Resource pages"><?php for ($i = 1; $i <= $pages; $i++): $params = array_filter(['q' => $search, 'category' => $filter, 'page' => $i], static fn($v) => $v !== ''); ?><a class="<?= $i === $page ? 'current' : '' ?>" href="?<?= h(http_build_query($params)) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a><?php endfor; ?></nav><?php endif; ?>
    </div></section>
    <section class="closing-cta page-wrap" id="about"><div><p class="eyebrow"><span class="eyebrow-line"></span> KEEP YOUR CURIOSITY CLOSE</p><h2>There is always<br><em>more to discover.</em></h2></div><a class="button button-light" href="#library">Back to the library <span>↑</span></a><span class="cta-star">✳</span></section>
  </main>
  <footer class="site-footer"><div class="page-wrap footer-top"><a class="brand brand-footer" href="index.php"><span class="brand-mark">N<span>✳</span></span><span class="brand-name">northstar<span class="brand-period">.</span><small>LEARNING STUDIO</small></span></a><p>A thoughtful space for<br>lifelong learners.</p><div class="footer-nav"><a href="#home">Home</a><a href="#library">Library</a><a href="add.php">Contribute</a></div><a class="back-top" href="#home">BACK TO TOP ↑</a></div><div class="page-wrap footer-bottom"><span>© 2026 NORTHSTAR LEARNING STUDIO</span><span>DESIGNED FOR THE CURIOUS <b>✳</b></span><span>BUILT WITH PHP & MYSQL</span></div></footer>
</body></html>
