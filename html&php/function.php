<?php
// Start sessie voor login beheer
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================== DATABASE CONNECTIE ====================
function getDatabaseConnection() {
    $host = 'localhost';
    $db   = 'workshop_systeem'; 
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';
    
    try {
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connectie mislukt: " . $e->getMessage());
    }
}

// ==================== STUDENT FUNCTIES ====================

/**
 * Registreer een nieuwe student
 */
function registerStudent($studentNumber, $fullName, $email, $education, $password) {
    $pdo = getDatabaseConnection();
    
    // Check of studentnummer al bestaat
    $stmt = $pdo->prepare("SELECT studentNumber FROM students WHERE studentNumber = ?");
    $stmt->execute([$studentNumber]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Studentnummer bestaat al!'];
    }
    
    // Hash het wachtwoord voor veiligheid
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert nieuwe student
    $stmt = $pdo->prepare("
        INSERT INTO students (studentNumber, fullName, email, education, password) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    try {
        $stmt->execute([$studentNumber, $fullName, $email, $education, $hashedPassword]);
        return ['success' => true, 'message' => 'Account succesvol aangemaakt!'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registratie mislukt: ' . $e->getMessage()];
    }
}

/**
 * Login student
 */
function loginStudent($studentNumber, $password) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("SELECT * FROM students WHERE studentNumber = ?");
    $stmt->execute([$studentNumber]);
    $student = $stmt->fetch();
    
    if ($student && password_verify($password, $student['password'])) {
        // Sla student info op in sessie
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student'] = [
            'id' => $student['id'],
            'studentNumber' => $student['studentNumber'],
            'fullName' => $student['fullName'],
            'email' => $student['email'],
            'education' => $student['education']
        ];
        return ['success' => true, 'message' => 'Welkom ' . $student['fullName'] . '!'];
    }
    
    return ['success' => false, 'message' => 'Ongeldige inloggegevens'];
}

/**
 * Check of student is ingelogd
 */
function isStudentLoggedIn() {
    return isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
}

/**
 * Haal ingelogde student op
 */
function getLoggedInStudent() {
    return isStudentLoggedIn() ? $_SESSION['student'] : null;
}

/**
 * Logout student
 */
function logoutStudent() {
    unset($_SESSION['student_logged_in']);
    unset($_SESSION['student']);
    session_destroy();
}

// ==================== DOCENT FUNCTIES ====================

/**
 * Login docent (simpele wachtwoord check)
 */
function loginTeacher($password) {
    // In productie zou je dit ook in de database moeten opslaan
    if ($password === 'admindocent') {
        $_SESSION['teacher_logged_in'] = true;
        return ['success' => true, 'message' => 'Welkom docent!'];
    }
    return ['success' => false, 'message' => 'Onjuist wachtwoord'];
}

/**
 * Check of docent is ingelogd
 */
function isTeacherLoggedIn() {
    return isset($_SESSION['teacher_logged_in']) && $_SESSION['teacher_logged_in'] === true;
}

/**
 * Logout docent
 */
function logoutTeacher() {
    unset($_SESSION['teacher_logged_in']);
    session_destroy();
}

// ==================== WORKSHOP FUNCTIES ====================

/**
 * Haal alle workshops op
 */
function getAllWorkshops() {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->query("SELECT * FROM workshops ORDER BY date ASC, time ASC");
    return $stmt->fetchAll();
}

/**
 * Haal een enkele workshop op
 */
function getWorkshopById($id) {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare("SELECT * FROM workshops WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Voeg een nieuwe workshop toe
 */
function addWorkshop($title, $teacher, $date, $time, $location, $description, $capacity, $category) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("
        INSERT INTO workshops (title, teacher, date, time, location, description, capacity, category) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    try {
        $stmt->execute([$title, $teacher, $date, $time, $location, $description, $capacity, $category]);
        return ['success' => true, 'message' => 'Workshop succesvol toegevoegd!'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Toevoegen mislukt: ' . $e->getMessage()];
    }
}

/**
 * Update een workshop
 */
function updateWorkshop($id, $title, $teacher, $date, $time, $location, $description, $capacity, $category) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("
        UPDATE workshops 
        SET title = ?, teacher = ?, date = ?, time = ?, location = ?, description = ?, capacity = ?, category = ?
        WHERE id = ?
    ");
    
    try {
        $stmt->execute([$title, $teacher, $date, $time, $location, $description, $capacity, $category, $id]);
        return ['success' => true, 'message' => 'Workshop bijgewerkt!'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Bijwerken mislukt: ' . $e->getMessage()];
    }
}

/**
 * Verwijder een workshop
 */
function deleteWorkshop($id) {
    $pdo = getDatabaseConnection();
    
    // Verwijder eerst alle inschrijvingen
    $stmt = $pdo->prepare("DELETE FROM enrollments WHERE workshop_id = ?");
    $stmt->execute([$id]);
    
    // Verwijder de workshop
    $stmt = $pdo->prepare("DELETE FROM workshops WHERE id = ?");
    $stmt->execute([$id]);
    
    return ['success' => true, 'message' => 'Workshop verwijderd!'];
}

// ==================== INSCHRIJVING FUNCTIES ====================

/**
 * Schrijf student in voor workshop
 */
function enrollStudent($workshopId, $studentNumber) {
    $pdo = getDatabaseConnection();
    
    // Check of workshop bestaat
    $workshop = getWorkshopById($workshopId);
    if (!$workshop) {
        return ['success' => false, 'message' => 'Workshop niet gevonden'];
    }
    
    // Check of student al is ingeschreven
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE workshop_id = ? AND student_number = ?");
    $stmt->execute([$workshopId, $studentNumber]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Je bent al ingeschreven voor deze workshop'];
    }
    
    // Check capaciteit
    $currentEnrollments = getEnrollmentCount($workshopId);
    if ($currentEnrollments >= $workshop['capacity']) {
        return ['success' => false, 'message' => 'Deze workshop is helaas vol'];
    }
    
    // Schrijf in
    $stmt = $pdo->prepare("INSERT INTO enrollments (workshop_id, student_number) VALUES (?, ?)");
    try {
        $stmt->execute([$workshopId, $studentNumber]);
        return ['success' => true, 'message' => 'Succesvol ingeschreven!'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Inschrijven mislukt: ' . $e->getMessage()];
    }
}

/**
 * Uitschrijven student van workshop
 */
function unenrollStudent($workshopId, $studentNumber) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("DELETE FROM enrollments WHERE workshop_id = ? AND student_number = ?");
    $stmt->execute([$workshopId, $studentNumber]);
    
    return ['success' => true, 'message' => 'Uitgeschreven van workshop'];
}

/**
 * Haal alle inschrijvingen van een student op
 */
function getStudentEnrollments($studentNumber) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("
        SELECT w.*, e.enrolled_at 
        FROM workshops w
        INNER JOIN enrollments e ON w.id = e.workshop_id
        WHERE e.student_number = ?
        ORDER BY w.date ASC, w.time ASC
    ");
    $stmt->execute([$studentNumber]);
    return $stmt->fetchAll();
}

/**
 * Haal alle deelnemers van een workshop op
 */
function getWorkshopParticipants($workshopId) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("
        SELECT s.*, e.enrolled_at 
        FROM students s
        INNER JOIN enrollments e ON s.studentNumber = e.student_number
        WHERE e.workshop_id = ?
        ORDER BY e.enrolled_at ASC
    ");
    $stmt->execute([$workshopId]);
    return $stmt->fetchAll();
}

/**
 * Tel aantal inschrijvingen voor een workshop
 */
function getEnrollmentCount($workshopId) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE workshop_id = ?");
    $stmt->execute([$workshopId]);
    $result = $stmt->fetch();
    return $result['count'];
}

/**
 * Check of student is ingeschreven voor een workshop
 */
function isStudentEnrolled($workshopId, $studentNumber) {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE workshop_id = ? AND student_number = ?");
    $stmt->execute([$workshopId, $studentNumber]);
    return $stmt->fetch() !== false;
}

// ==================== HELPER FUNCTIES ====================

/**
 * Sanitize input
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect functie
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Set notificatie in sessie
 */
function setNotification($message, $type = 'success') {
    $_SESSION['notification'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Haal notificatie op en verwijder deze
 */
function getNotification() {
    if (isset($_SESSION['notification'])) {
        $notification = $_SESSION['notification'];
        unset($_SESSION['notification']);
        return $notification;
    }
    return null;
}
