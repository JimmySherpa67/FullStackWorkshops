<?php
require 'session_config.php';
require 'connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.levelName = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.courseID, m.title, m.description, m.imagePath, m.imageAlt, m.levelName, m.lengthWeeks'
    . $fromSql . $whereSql
    . ' ORDER BY m.courseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

require __DIR__ . '/header.php';
?>
  <div class="layout">
    <main>

      <section id="home" class="hero">
        <div class="hero-text">
          <p class="eyebrow">Open study hub for tech learners</p>
          <h1>Build real-world skills with DevTrack</h1>
          <p>Structured project guides, hands-on labs, reference sheets, and revision media in one place. Choose a track, practice with real tools, and ship projects every week.</p>
          <a href="#courses" class="button">Explore courses</a>
        </div>
        <img src="https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?auto=format&fit=crop&w=1400&q=80" alt="Developer sketching an app layout on a tablet beside a laptop">
      </section>

      <section id="courses">
        <h2>Available Tracks</h2>
        <p>Pick a specialized track to start building. Each course comes with weekly labs, starter files, and a capstone challenge.</p>
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All</option>
            <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>
        <?php
        $totalWeeks = 0;
        foreach ($rows as $row) {
            $totalWeeks += (int) $row['lengthWeeks'];
        }
        ?>
        <p><?= $totalRecords ?> tracks available</p>
        <p>Total study time: <?= htmlspecialchars($totalWeeks === 1 ? '1 week' : $totalWeeks . ' weeks') ?></p>
        <div class="card-group">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <article class="course-card">
              <?php if (!empty($row['imagePath'])): ?>
                <?php if (preg_match('#^https?://#i', $row['imagePath'])): ?>
                  <img src="<?= htmlspecialchars($row['imagePath']) ?>"
                       alt="<?= htmlspecialchars($row['imageAlt'] ?? '') ?>">
                <?php else: ?>
                  <img src="uploads/<?= rawurlencode($row['imagePath']) ?>"
                       alt="<?= htmlspecialchars($row['imageAlt'] ?? '') ?>">
                <?php endif; ?>
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['title']) ?></h3>
              <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
              <ul class="course-meta">
                <li>Level: <?= htmlspecialchars($row['levelName'] ?? '') ?></li>
                <li>Length: <?= htmlspecialchars((int) $row['lengthWeeks'] === 1 ? '1 week' : (int) $row['lengthWeeks'] . ' weeks') ?></li>
              </ul>
              <p class="card-actions">
                <a href="edit.php?id=<?= (int) $row['courseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['courseID'] ?>">Delete</a>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="pager">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </p>

        <h2>Beginner tracks</h2>
        <?php
        $beginnerStmt = $pdo->prepare(
            'SELECT courseID, title, description, imagePath, imageAlt, levelName, lengthWeeks
             FROM Course
             WHERE levelName = :level
             ORDER BY courseID DESC'
        );
        $beginnerStmt->execute(['level' => 'Beginner']);
        $beginnerRows = $beginnerStmt->fetchAll();
        ?>
        <div class="card-group">
          <?php if (!$beginnerRows): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($beginnerRows as $row): ?>
            <article class="course-card">
              <?php if (!empty($row['imagePath'])): ?>
                <?php if (preg_match('#^https?://#i', $row['imagePath'])): ?>
                  <img src="<?= htmlspecialchars($row['imagePath']) ?>"
                       alt="<?= htmlspecialchars($row['imageAlt'] ?? '') ?>">
                <?php else: ?>
                  <img src="uploads/<?= rawurlencode($row['imagePath']) ?>"
                       alt="<?= htmlspecialchars($row['imageAlt'] ?? '') ?>">
                <?php endif; ?>
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['title']) ?></h3>
              <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
              <ul class="course-meta">
                <li>Level: <?= htmlspecialchars($row['levelName'] ?? '') ?></li>
                <li>Length: <?= htmlspecialchars((int) $row['lengthWeeks'] === 1 ? '1 week' : (int) $row['lengthWeeks'] . ' weeks') ?></li>
              </ul>
              <p class="card-actions">
                <a href="edit.php?id=<?= (int) $row['courseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['courseID'] ?>">Delete</a>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="resources">
        <h2>Toolkit &amp; References</h2>
        <p>Curated documentation and interactive sandboxes to help you practice. External links open in a new tab.</p>
        <div class="resource-grid">
          <article class="resource featured">
            <h3>Figma Learn</h3>
            <p>Official tutorials covering auto-layout, component libraries, and interactive prototyping for modern interfaces.</p>
            <a href="https://help.figma.com/hc/en-us" target="_blank" rel="noopener">Open Figma Learn</a>
          </article>
          <article class="resource">
            <h3>Kaggle Learn</h3>
            <p>Hands-on micro-courses for Python, Pandas, and data visualization using live browser notebooks.</p>
            <a href="https://www.kaggle.com/learn" target="_blank" rel="noopener">Visit Kaggle Learn</a>
          </article>
          <article class="resource">
            <h3>Unity Learn</h3>
            <p>Step-by-step pathways for C# game programming, lighting, animation, and scene optimization.</p>
            <a href="https://learn.unity.com/" target="_blank" rel="noopener">Start Unity Learn</a>
          </article>
          <article class="resource">
            <h3>Linux Journey</h3>
            <p>Clear, interactive lessons on shell commands, permissions, processes, and system administration.</p>
            <a href="https://linuxjourney.com/" target="_blank" rel="noopener">Explore Linux Journey</a>
          </article>
          <article class="resource">
            <h3>Playwright Docs</h3>
            <p>Guides and examples for writing fast, reliable end-to-end tests across modern web browsers.</p>
            <a href="https://playwright.dev/docs/intro" target="_blank" rel="noopener">Read Playwright Docs</a>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Studio &amp; Sessions</h2>
        <p>Bite-sized demos, audio discussions, and workflow snapshots to sharpen your daily practice.</p>
        <div class="media-group">
          <figure>
            <video controls preload="metadata" poster="https://images.unsplash.com/photo-1556075798-4825dfaaf498?auto=format&fit=crop&w=1200&q=80">
              <source src="https://videos.pexels.com/video-files/7989672/7989672-sd_640_360_25fps.mp4" type="video/mp4">
              Your browser cannot play this video. <a href="https://videos.pexels.com/video-files/7989672/7989672-sd_640_360_25fps.mp4">Download the video</a> instead.
            </video>
            <figcaption>Quick demo: resolving Git merge conflicts cleanly in under 90 seconds.</figcaption>
          </figure>
          <figure>
            <audio controls preload="metadata">
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              Your browser cannot play this audio. <a href="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3">Download the episode</a> instead.
            </audio>
            <figcaption>DevTrack Audio, Episode 4: building consistency without burning out.</figcaption>
          </figure>
          <figure>
            <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80" alt="Whiteboard covered with user flow arrows and wireframe boxes">
            <figcaption>Sketching user flows on paper or a whiteboard saves hours of rewriting code later.</figcaption>
          </figure>
        </div>
      </section>

    </main>

    <aside>
      <h2>Student Desk</h2>
      <h3>Practice habits</h3>
      <ol>
        <li>Build a small project after every new topic.</li>
        <li>Read error messages line by line before searching.</li>
        <li>Commit your progress to Git at the end of each session.</li>
      </ol>
      <h3>Upcoming milestones</h3>
      <ul>
        <li><strong>Week 3:</strong> Figma wireframe review</li>
        <li><strong>Week 5:</strong> Pandas data report</li>
        <li><strong>Week 7:</strong> Linux shell script lab</li>
      </ul>
      <h3>Course at a glance</h3>
      <ul>
        <?php if (!$rows): ?>
          <li>No records found.</li>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
          <li><?= htmlspecialchars($row['title']) ?> (<?= htmlspecialchars((int) $row['lengthWeeks'] === 1 ? '1 week' : (int) $row['lengthWeeks'] . ' weeks') ?>)</li>
        <?php endforeach; ?>
      </ul>
      <h3>Quick links</h3>
      <ul>
        <li><a href="https://docs.github.com/" target="_blank" rel="noopener">GitHub Documentation</a></li>
        <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp Guides</a></li>
      </ul>
    </aside>
  </div>
<?php require __DIR__ . '/footer.php'; ?>
