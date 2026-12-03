<?php
session_start();
if(empty($_SESSION['admin'])){
    header('Location: admin_login.php');
    exit;
}

require_once 'db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=vidyavinayaka_feedback_2026.csv');

$out = fopen('php://output','w');

$headers = [
    'ID','Date','User Type','Name','Course/Class','Section',
    'Decoration & Theme','Mahapuja & Mangalarathi',
    'Cultural Events','IoT Models','Ganesh Visarjana'
];
fputcsv($out,$headers);

$res = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");

while($r=$res->fetch_assoc()){
    fputcsv($out,[
        $r['id'],
        $r['created_at'],
        $r['user_type'],
        $r['name'],
        $r['course'],
        $r['section'],
        $r['q1'],
        $r['q2'],
        $r['q3'],
        $r['q4'],
        $r['q5']
    ]);
}

fclose($out);
exit;
?>
