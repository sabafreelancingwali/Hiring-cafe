// Get friends for chat
$stmt = $pdo->prepare("SELECT u.id,u.name FROM friends f JOIN users u 
    ON (f.friend_id=u.id OR f.user_id=u.id)
    WHERE (f.user_id=? OR f.friend_id=?) AND f.status='accepted' AND u.id!=?");
$stmt->execute([$user_id,$user_id,$user_id]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
