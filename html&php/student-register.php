<?php
// Verwerk registratie formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_register'])) {
    $fullName = sanitizeInput($_POST['fullName']);
    $studentNumber = sanitizeInput($_POST['studentNumber']);
    $email = sanitizeInput($_POST['email']);
    $education = sanitizeInput($_POST['education']);
    $password = $_POST['password'];
    
    $result = registerStudent($studentNumber, $fullName, $email, $education, $password);
    
    setNotification($result['message'], $result['success'] ? 'success' : 'error');
    
    if ($result['success']) {
        redirect('index.php?page=student-login');
    }
}
?>

<div class="login-container fade-in">
    <form method="POST" class="login-form">
        <h2>Account Maken</h2>
        <p>Maak een nieuw leerling account aan</p>
        
        <div>
            <label for="fullName">Volledige naam</label>
            <input 
                type="text" 
                id="fullName"
                name="fullName" 
                required 
                placeholder="Voer je volledige naam in" 
                class="input-field"
            >
        </div>
        
        <div>
            <label for="studentNumber">Studentnummer</label>
            <input 
                type="text" 
                id="studentNumber"
                name="studentNumber" 
                required 
                placeholder="bijv. 12345" 
                class="input-field"
            >
        </div>
        
        <div>
            <label for="education">Opleiding</label>
            <input 
                type="text" 
                id="education"
                name="education" 
                required 
                placeholder="Voer je opleiding in" 
                class="input-field"
            >
        </div>
        
        <div>
            <label for="email">School e-mail</label>
            <input 
                type="email" 
                id="email"
                name="email" 
                required 
                placeholder="jouwnaam@ter-aa.nl" 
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
                minlength="6"
                placeholder="Minimaal 6 tekens" 
                class="input-field"
            >
        </div>
        
        <button 
            type="submit"
            name="student_register" 
            class="btn-login"
        >
            Registreren
        </button>
        
        <div class="login-links">
            <a href="index.php?page=student-login" class="link-to-login">
                Al een account? Login
            </a>
            
            <a href="index.php?page=landing" class="link-back">
                Terug naar start
            </a>
        </div>
    </form>
</div>