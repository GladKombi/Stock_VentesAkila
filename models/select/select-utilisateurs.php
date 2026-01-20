<?php
// Récupérer les utilisateurs
try {
    $sql = "SELECT * FROM UTILISATEURS ORDER BY date_creation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculer les statistiques
    $totalUtilisateurs = count($utilisateurs);
    $utilisateursActifs = 0;
    $utilisateursCeMois = 0;
    $currentMonth = date('m');
    $currentYear = date('Y');
    
    foreach ($utilisateurs as $user) {
        if ($user['statut'] == 1) {
            $utilisateursActifs++;
        }
        
        $userMonth = date('m', strtotime($user['date_creation']));
        $userYear = date('Y', strtotime($user['date_creation']));
        if ($userMonth == $currentMonth && $userYear == $currentYear) {
            $utilisateursCeMois++;
        }
    }
    
} catch (PDOException $e) {
    $utilisateurs = [];
    $totalUtilisateurs = 0;
    $utilisateursActifs = 0;
    $utilisateursCeMois = 0;
}