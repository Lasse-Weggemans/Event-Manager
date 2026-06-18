<?php
// 1. BEVEILIGING & LOGICA (Bovenaan)
if (!isTeacherLoggedIn()) {
    redirect('index.php?page=teacher-login');
}

// Uitloggen
if (isset($_GET['logout'])) {
    logoutTeacher();
    setNotification('Uitgelogd', 'success');
    redirect('index.php?page=landing');
}

// Workshop toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_workshop'])) {
    $result = addWorkshop(
        sanitizeInput($_POST['title']),
        sanitizeInput($_POST['teacher']),
        sanitizeInput($_POST['date']),
        sanitizeInput($_POST['time']),
        sanitizeInput($_POST['location']),
        sanitizeInput($_POST['description']),
        (int)$_POST['capacity'],
        sanitizeInput($_POST['category'])
    );
    setNotification($result['message'], $result['success'] ? 'success' : 'error');
    redirect('index.php?page=teacher-dashboard');
}

// Workshop verwijderen
if (isset($_GET['delete'])) {
    deleteWorkshop((int)$_GET['delete']);
    setNotification('Workshop verwijderd', 'success');
    redirect('index.php?page=teacher-dashboard');
}

// Data ophalen voor de tabel
$workshops = getAllWorkshops();

// Deelnemers bekijken
$viewingParticipants = null;
$participants = [];
if (isset($_GET['participants'])) {
    $viewingParticipants = getWorkshopById((int)$_GET['participants']);
    $participants = getWorkshopParticipants((int)$_GET['participants']);
}
?>

<div class="fade-in">
    <nav class="dashboard-nav">
        <h2 class="text-emerald font-bold" style="font-size: 1.25rem;">Docent Portaal</h2>
        <a href="index.php?page=teacher-dashboard&logout=1" class="btn-logout">
            Uitloggen
        </a>
    </nav>

    <main class="dashboard-main" style="max-width: 1152px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Workshop Beheer</h1>
            <button onclick="document.getElementById('modal').classList.remove('hidden')" 
                    class="btn-login bg-emerald" style="width: auto; padding: 0.75rem 1.5rem;">
                + Nieuwe Workshop
            </button>
        </div>

        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>WORKSHOP</th>
                        <th>STATUS</th>
                        <th style="text-align: right;">ACTIES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($workshops)): ?>
                        <?php foreach ($workshops as $ws): 
                            $count = getEnrollmentCount($ws['id']);
                        ?>
                            <tr>
                                <td>
                                    <div class="font-bold" style="font-size: 1.125rem;"><?php echo htmlspecialchars($ws['title']); ?></div>
                                    <div class="text-xs text-slate-400"><?php echo htmlspecialchars($ws['teacher']); ?> • <?php echo htmlspecialchars($ws['location']); ?></div>
                                </td>
                                <td>
                                    <span class="font-bold" style="font-size: 0.875rem;"><?php echo $count; ?> / <?php echo $ws['capacity']; ?></span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="?page=teacher-dashboard&participants=<?php echo $ws['id']; ?>" 
                                       class="btn-participants" style="margin-right: 0.5rem;">Deelnemers</a>
                                    <a href="?page=teacher-dashboard&delete=<?php echo $ws['id']; ?>" 
                                       onclick="return confirm('Weet je het zeker?')"
                                       class="btn-toggle" style="background-color: #fee2e2; color: #ef4444;">Verwijder</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="padding: 3rem; text-align: center; color: #94a3b8;">Geen workshops gevonden. Maak er een aan!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div id="modal" class="modal-overlay hidden">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.5rem; font-weight: 700;">Nieuwe Workshop</h3>
            <button type="button" onclick="document.getElementById('modal').classList.add('hidden')" style="background:none; border:none; cursor:pointer; color:#94a3b8; font-size: 1.5rem;">✕</button>
        </div>
        
        <form method="POST" class="input-group">
            <input name="title" required placeholder="Titel" class="input-field">
            <input name="teacher" required placeholder="Docent" class="input-field">
            
            <div class="form-grid">
                <input name="date" type="date" required class="input-field">
                <input name="time" required placeholder="Bijv. 10:00 - 12:00" class="input-field">
            </div>
            
            <div class="form-grid">
                <input name="location" required placeholder="Lokaal" class="input-field">
                <input name="capacity" type="number" required placeholder="Capaciteit" class="input-field">
            </div>
            
            <select name="category" class="input-field">
                <option>Creatief</option>
                <option>Techniek</option>
                <option>Business</option>
                <option>Algemeen</option>
            </select>
            
            <textarea name="description" placeholder="Beschrijving" class="input-field" style="height: 100px; resize: none;"></textarea>
            
            <button type="submit" name="add_workshop" class="btn-login bg-emerald">Opslaan</button>
        </form>
    </div>
</div>

<?php if ($viewingParticipants): ?>
<div class="modal-overlay">
    <div class="modal-content" style="max-width: 40rem; padding: 0;">
        <div style="padding: 2rem; border-bottom: 1px solid #e2e8f0; background-color: #ecfdf5; display: flex; justify-content: space-between;">
            <div>
                <h3 style="font-size: 1.5rem; font-weight: 700;">Deelnemerslijst</h3>
                <p class="text-emerald"><?php echo htmlspecialchars($viewingParticipants['title']); ?></p>
            </div>
            <a href="?page=teacher-dashboard" style="text-decoration:none; color:#94a3b8; font-size: 1.5rem;">✕</a>
        </div>
        
        <div style="padding: 2rem; max-height: 60vh; overflow-y: auto;">
            <?php if (empty($participants)): ?>
                <p style="text-align: center; color: #94a3b8; padding: 2rem 0;">Nog geen inschrijvingen</p>
            <?php else: ?>
                <?php foreach ($participants as $s): ?>
                    <div class="participant-row">
                        <div class="avatar"><?php echo strtoupper(substr($s['fullName'], 0, 1)); ?></div>
                        <div>
                            <div class="font-bold"><?php echo htmlspecialchars($s['fullName']); ?></div>
                            <div class="text-xs text-slate-400"><?php echo htmlspecialchars($s['studentNumber']); ?> • <?php echo htmlspecialchars($s['education']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0;">
            <a href="?page=teacher-dashboard" class="btn-close-modal">Sluiten</a>
        </div>
    </div>
</div>
<?php endif; ?>