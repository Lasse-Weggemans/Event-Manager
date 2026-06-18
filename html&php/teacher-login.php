<?php
// Als docent al is ingelogd, redirect naar dashboard
if (isTeacherLoggedIn()) {
    redirect('index.php?page=teacher-dashboard');
}

// Verwerk login formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['teacher_login'])) {
    $password = $_POST['password'];
    
    $result = loginTeacher($password);
    
    if ($result['success']) {
        setNotification($result['message'], 'success');
        redirect('index.php?page=teacher-dashboard');
    } else {
        setNotification($result['message'], 'error');
    }
}
?>

<div class="login-container fade-in">
    <form method="POST" class="login-form">
        <h2>Docent Login</h2>
        <p>Vul je wachtwoord in om door te gaan</p>
        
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
            name="teacher_login"
            class="btn-login bg-emerald"
        >
            Inloggen
        </button>
        
        <div class="login-links">
            <a href="index.php?page=landing" class="link-back">
                Terug naar start
            </a>
        </div>
        
        <div class="test-credentials">
            <strong>Test credentials:</strong><br>
            Wachtwoord: <code>admindocent</code>
        </div>
    </form>
</div>