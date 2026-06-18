<?php
/**
 * STUDENT DASHBOARD
 * Dit is het PHP bestand - NIET de CSS!
 * De CSS staat in styles.css
 */

// 1. VEILIGHEIDSCHECK & LOGICA
if (!isStudentLoggedIn()) {
    redirect('index.php?page=student-login');
}

// Data van de ingelogde student ophalen
$student = getLoggedInStudent();

// Fallback voor als sessie corrupt is
if (!$student) {
    $student = ['fullName' => 'Student', 'studentNumber' => '000000'];
}

// Bepalen welke weergave (Aanbod of Mijn Planning)
$subView = isset($_GET['view']) ? $_GET['view'] : 'browse';

// Uitloggen verwerken
if (isset($_GET['logout'])) {
    logoutStudent();
    setNotification('Succesvol uitgelogd', 'success');
    redirect('index.php?page=landing');
}

// Inschrijven / Uitschrijven acties
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['enroll'])) {
        $workshopId = (int)$_POST['workshop_id'];
        $result = enrollStudent($workshopId, $student['studentNumber']);
        setNotification($result['message'], $result['success'] ? 'success' : 'error');
        redirect("index.php?page=student-dashboard&view=$subView");
    }
    
    if (isset($_POST['unenroll'])) {
        $workshopId = (int)$_POST['workshop_id'];
        $result = unenrollStudent($workshopId, $student['studentNumber']);
        setNotification($result['message'], $result['success'] ? 'success' : 'error');
        redirect("index.php?page=student-dashboard&view=mine");
    }
}

// Data ophalen voor de lijsten
$allWorkshops = getAllWorkshops();
$myEnrollments = getStudentEnrollments($student['studentNumber']);
?>

<div class="fade-in">
    <nav class="dashboard-nav">
        <div class="nav-brand">
            <h2>Workshop Hub</h2>
            <span class="nav-user"><?php echo htmlspecialchars($student['fullName']); ?></span>
        </div>
        <div class="nav-actions">
            <a href="index.php?page=student-dashboard&view=<?php echo $subView === 'browse' ? 'mine' : 'browse'; ?>" 
               class="btn-toggle">
                <?php echo $subView === 'browse' ? 'Mijn Planning' : 'Workshops'; ?>
            </a>
            
            <a href="index.php?page=student-dashboard&logout=1" class="btn-logout">
                Uitloggen
            </a>
        </div>
    </nav>

    <main class="dashboard-main">
        <?php if ($subView === 'browse'): ?>
            <h1>Beschikbaar Aanbod</h1>
            
            <div class="workshop-grid">
                <?php if (!empty($allWorkshops)): ?>
                    <?php foreach ($allWorkshops as $workshop): 
                        $enrollmentCount = getEnrollmentCount($workshop['id']);
                        $isEnrolled = isStudentEnrolled($workshop['id'], $student['studentNumber']);
                        $isFull = $enrollmentCount >= $workshop['capacity'];
                    ?>
                        <div class="workshop-card <?php echo $isEnrolled ? 'enrolled' : ''; ?>">
                            <?php if ($isEnrolled): ?>
                                <div class="enrolled-badge">Ingeschreven</div>
                            <?php endif; ?>
                            
                            <h3><?php echo htmlspecialchars($workshop['title']); ?></h3>
                            <p class="workshop-teacher"><?php echo htmlspecialchars($workshop['teacher']); ?></p>
                            
                            <div class="workshop-info">
                                <div><?php echo date('d-m-Y', strtotime($workshop['date'])); ?> • <?php echo htmlspecialchars($workshop['time']); ?></div>
                                <div><?php echo htmlspecialchars($workshop['location']); ?></div>
                                <div class="workshop-capacity"><?php echo $enrollmentCount; ?> / <?php echo $workshop['capacity']; ?> plekken</div>
                            </div>
                            
                            <form method="POST">
                                <input type="hidden" name="workshop_id" value="<?php echo $workshop['id']; ?>">
                                <?php if ($isEnrolled): ?>
                                    <button type="button" disabled class="btn-enrolled-disabled">
                                        Al ingeschreven
                                    </button>
                                <?php elseif ($isFull): ?>
                                    <button type="button" disabled class="btn-full-disabled">
                                        Vol
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="enroll" class="btn-enroll-full">
                                        Inschrijven
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-grid">
                        <p>Er zijn momenteel geen workshops beschikbaar.</p>
                    </div>
                <?php endif; ?>
            </div>
            
        <?php else: ?>
            <h1>Mijn Planning</h1>
            
            <div class="planning-list">
                <?php if (empty($myEnrollments)): ?>
                    <div class="empty-container">
                        <p>Nog geen workshops op je planning</p>
                        <a href="index.php?page=student-dashboard&view=browse" class="btn-toggle">Ontdek workshops</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($myEnrollments as $workshop): ?>
                        <div class="planning-item">
                            <div class="planning-item-content">
                                <h4><?php echo htmlspecialchars($workshop['title']); ?></h4>
                                <p class="planning-item-info">
                                    <?php echo date('d-m-Y', strtotime($workshop['date'])); ?> • 
                                    <?php echo htmlspecialchars($workshop['time']); ?> • 
                                    <?php echo htmlspecialchars($workshop['location']); ?>
                                </p>
                            </div>
                            
                            <div class="planning-actions">
                                <span class="status-tag">Bevestigd</span>
                                <form method="POST" class="inline-form" onsubmit="return confirm('Weet je zeker dat je je wilt uitschrijven?');">
                                    <input type="hidden" name="workshop_id" value="<?php echo $workshop['id']; ?>">
                                    <button type="submit" name="unenroll" class="btn-delete">×</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>