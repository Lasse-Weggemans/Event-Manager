<?php
// PHP logica blijft hetzelfde
if (isStudentLoggedIn()) {
    redirect('index.php?page=student-dashboard');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_login'])) {
    $studentNumber = sanitizeInput($_POST['studentNumber']);
    $password = $_POST['password'];
    
    $result = loginStudent($studentNumber, $password);
    
    if ($result['success']) {
        setNotification($result['message'], 'success');
        redirect('index.php?page=student-dashboard');
    } else {
        setNotification($result['message'], 'error');
    }
}
?>

<div class="login-container fade-in">
    <form method="POST" class="login-form">
        <h2>Leerling Login</h2>
        <p>Vul je gegevens in om door te gaan</p>
        
        <div>
            <label for="studentNumber">Studentnummer</label>
            <input 
                type="text" 
                id="studentNumber"
                name="studentNumber" 
                required 
                placeholder="Voer je studentnummer in" 
                class="input-field"
            >
        </div>
        
        <div>
            <label for="password">Wachtwoord</label>
            <input 
                type="password" 
                id="password"
                name="password" 
                required 
                placeholder="Voer je wachtwoord in" 
                class="input-field"
            >
        </div>
        
        <button 
            type="submit" 
            name="student_login"
            class="btn-login"
        >
            Inloggen
        </button>
        
        <div class="login-links">
            <a href="index.php?page=student-register" class="link-create-account">
                Account aanmaken
            </a>
            
            <a href="index.php?page=landing" class="link-back">
                Terug naar start
            </a>
        </div>
    </form>
</div>