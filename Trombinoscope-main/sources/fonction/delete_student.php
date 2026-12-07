<?php include_once '../partials/header.php';
function deleteStudent($db, $studentId)
{
    $sql = "DELETE FROM `students`
    WHERE `id` = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':id', $studentId, PDO::PARAM_INT);
    $stmt->execute();
}
