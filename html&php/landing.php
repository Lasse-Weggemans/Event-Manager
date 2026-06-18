<?php 
// Alleen het bestand laden, nog niets op het scherm zetten!
include_once __DIR__ . '/../include/function.php'; 
?>
<body>

<div class="hero-wrapper fade-in">
    <header>
        <h1 class="hero-title">
            Workshop Hub <span class="text-blue">Ter AA</span>
        </h1>
        <p class="hero-subtitle">
            Kies je favoriete workshops of beheer het aanbod als docent.
        </p>
    </header>
    
    <main class="card-grid">
        <a href="index.php?page=student-login" class="card student-card">
            <svg class="icon icon-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <h2>Leerling Login</h2>
            <p>Inschrijven voor workshops</p>
        </a>
        
        <a href="index.php?page=teacher-login" class="card teacher-card">
            <svg class="icon icon-emerald" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <h2>Docent Portaal</h2>
            <p>Workshops en lijsten beheren</p>
        </a>
    </main>
</div>

</body>
</html>