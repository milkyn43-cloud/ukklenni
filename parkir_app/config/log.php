<?php
function logAktivitas($conn, $id_user, $role, $aktivitas) {
    $stmt = $conn->prepare(
        "INSERT INTO log_aktivitas (id_user, role, aktivitas) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iss", $id_user, $role, $aktivitas);
    $stmt->execute();
}
