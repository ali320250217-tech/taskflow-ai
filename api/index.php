<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function inputData(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) respond(['success' => false, 'message' => 'Invalid JSON request.'], 400);
    return $data;
}
function cleanText($value, int $max, string $field): string {
    $value = trim((string)$value);
    if ($value === '' || preg_match_all('/./us', $value) > $max) {
        respond(['success' => false, 'message' => "$field is required and must be at most $max characters."], 422);
    }
    if (preg_match('/[<>]/u', $value)) {
        respond(['success' => false, 'message' => "$field contains invalid characters."], 422);
    }
    return $value;
}
function validDate($value): ?string {
    if ($value === '' || $value === null) return null;
    $d = DateTime::createFromFormat('!Y-m-d', (string)$value);
    if (!$d || $d->format('Y-m-d') !== $value) respond(['success' => false, 'message' => 'Please enter a valid deadline.'], 422);
    return $value;
}
function validTime($value): ?string {
    if ($value === '' || $value === null) return null;
    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', (string)$value)) respond(['success' => false, 'message' => 'Please enter a valid time.'], 422);
    return $value;
}
function csrfCheck(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) respond(['success' => false, 'message' => 'Your session expired. Refresh the page and try again.'], 403);
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET') csrfCheck();

try {
    // TASKS: list, create, update, change status and delete.
    if ($action === 'tasks' && $method === 'GET') {
        $q = $pdo->prepare("SELECT id, title, deadline, TIME_FORMAT(due_time, '%H:%i') AS dueTime, effort, importance, status, created_at AS created, done_at AS doneAt FROM tasks WHERE workspace_id = ? ORDER BY created_at DESC");
        $q->execute([$workspaceId]);
        respond(['success' => true, 'data' => $q->fetchAll()]);
    }
    if ($action === 'tasks' && $method === 'POST') {
        $d = inputData();
        $title = cleanText($d['title'] ?? '', 120, 'Task title');
        $deadline = validDate($d['deadline'] ?? null);
        $dueTime = validTime($d['dueTime'] ?? null);
        $effort = filter_var($d['effort'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($effort === false || $effort < 0.25 || $effort > 100) respond(['success'=>false,'message'=>'Effort must be between 0.25 and 100 hours.'], 422);
        $importance = $d['importance'] ?? 'Medium';
        if (!in_array($importance, ['High','Medium','Low'], true)) respond(['success'=>false,'message'=>'Choose a valid importance level.'], 422);
        $id = filter_var($d['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id) {
            $q = $pdo->prepare('UPDATE tasks SET title=?, deadline=?, due_time=?, effort=?, importance=? WHERE id=? AND workspace_id=?');
            $q->execute([$title,$deadline,$dueTime,$effort,$importance,$id,$workspaceId]);
            if (!$q->rowCount()) {
                $check=$pdo->prepare('SELECT id FROM tasks WHERE id=? AND workspace_id=?'); $check->execute([$id,$workspaceId]);
                if (!$check->fetch()) respond(['success'=>false,'message'=>'Task not found.'],404);
            }
            respond(['success'=>true,'message'=>'Task updated successfully.']);
        }
        $q=$pdo->prepare("INSERT INTO tasks (workspace_id,title,deadline,due_time,effort,importance,status) VALUES (?,?,?,?,?,?,'todo')");
        $q->execute([$workspaceId,$title,$deadline,$dueTime,$effort,$importance]);
        respond(['success'=>true,'message'=>'Task added successfully.','id'=>(int)$pdo->lastInsertId()],201);
    }
    if ($action === 'task-status' && $method === 'POST') {
        $d=inputData(); $id=filter_var($d['id']??null,FILTER_VALIDATE_INT); $status=$d['status']??'';
        if (!$id || !in_array($status,['todo','doing','done'],true)) respond(['success'=>false,'message'=>'Invalid task or status.'],422);
        $q=$pdo->prepare('UPDATE tasks SET status=?, done_at=? WHERE id=? AND workspace_id=?');
        $q->execute([$status,$status==='done'?date('Y-m-d H:i:s'):null,$id,$workspaceId]);
        respond(['success'=>true]);
    }
    if ($action === 'task-delete' && $method === 'POST') {
        $d=inputData(); $id=filter_var($d['id']??null,FILTER_VALIDATE_INT);
        if (!$id) respond(['success'=>false,'message'=>'Invalid task ID.'],422);
        $q=$pdo->prepare('DELETE FROM tasks WHERE id=? AND workspace_id=?'); $q->execute([$id,$workspaceId]);
        respond(['success'=>true,'message'=>'Task deleted.']);
    }

    // HABITS: list, create, daily check/uncheck and delete.
    if ($action === 'habits' && $method === 'GET') {
        $q=$pdo->prepare("SELECT id,title,TIME_FORMAT(reminder_time, '%H:%i') AS time FROM habits WHERE workspace_id=? ORDER BY id DESC"); $q->execute([$workspaceId]);
        $habits=$q->fetchAll();
        $logs=$pdo->prepare('SELECT habit_id, log_date FROM habit_logs WHERE workspace_id=?'); $logs->execute([$workspaceId]);
        $map=[]; foreach($logs->fetchAll() as $log) $map[$log['habit_id']][]=$log['log_date'];
        foreach($habits as &$h) $h['dates']=$map[$h['id']]??[];
        respond(['success'=>true,'data'=>$habits]);
    }
    if ($action === 'habits' && $method === 'POST') {
        $d=inputData(); $title=cleanText($d['title']??'',80,'Habit name'); $time=validTime($d['time']??null);
        $q=$pdo->prepare('INSERT INTO habits(workspace_id,title,reminder_time) VALUES(?,?,?)'); $q->execute([$workspaceId,$title,$time]);
        respond(['success'=>true,'message'=>'Habit added.','id'=>(int)$pdo->lastInsertId()],201);
    }
    if ($action === 'habit-toggle' && $method === 'POST') {
        $d=inputData(); $id=filter_var($d['id']??null,FILTER_VALIDATE_INT); $date=$d['date']??date('Y-m-d'); $checked=($d['checked']??false)===true;
        if (!$id || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)) respond(['success'=>false,'message'=>'Invalid habit or date.'],422);
        $check=$pdo->prepare('SELECT id FROM habits WHERE id=? AND workspace_id=?'); $check->execute([$id,$workspaceId]); if(!$check->fetch()) respond(['success'=>false,'message'=>'Habit not found.'],404);
        if($checked){$q=$pdo->prepare('INSERT IGNORE INTO habit_logs(workspace_id,habit_id,log_date) VALUES(?,?,?)');$q->execute([$workspaceId,$id,$date]);}
        else{$q=$pdo->prepare('DELETE FROM habit_logs WHERE workspace_id=? AND habit_id=? AND log_date=?');$q->execute([$workspaceId,$id,$date]);}
        respond(['success'=>true]);
    }
    if ($action === 'habit-delete' && $method === 'POST') {
        $d=inputData(); $id=filter_var($d['id']??null,FILTER_VALIDATE_INT); if(!$id) respond(['success'=>false,'message'=>'Invalid habit ID.'],422);
        $pdo->beginTransaction(); $q=$pdo->prepare('DELETE FROM habit_logs WHERE habit_id=? AND workspace_id=?');$q->execute([$id,$workspaceId]);
        $q=$pdo->prepare('DELETE FROM habits WHERE id=? AND workspace_id=?');$q->execute([$id,$workspaceId]);$pdo->commit();respond(['success'=>true]);
    }

    // NOTIFICATIONS are stored in MySQL and retrieved through AJAX.
    if ($action === 'notifications' && $method === 'GET') {
        $q=$pdo->prepare('SELECT id,title,body,created_at AS at,is_read AS `read` FROM notifications WHERE workspace_id=? ORDER BY id DESC LIMIT 30');$q->execute([$workspaceId]);
        respond(['success'=>true,'data'=>$q->fetchAll()]);
    }
    if ($action === 'notification-add' && $method === 'POST') {
        $d=inputData();$title=cleanText($d['title']??'',80,'Notification title');$body=cleanText($d['body']??'',255,'Notification message');
        $q=$pdo->prepare('INSERT INTO notifications(workspace_id,title,body) VALUES(?,?,?)');$q->execute([$workspaceId,$title,$body]);respond(['success'=>true]);
    }
    if ($action === 'notifications-read' && $method === 'POST') {
        $q=$pdo->prepare('UPDATE notifications SET is_read=1 WHERE workspace_id=?');$q->execute([$workspaceId]);respond(['success'=>true]);
    }
    if ($action === 'notifications-clear' && $method === 'POST') {
        $q=$pdo->prepare('DELETE FROM notifications WHERE workspace_id=?');$q->execute([$workspaceId]);respond(['success'=>true]);
    }
    respond(['success'=>false,'message'=>'Unknown API action.'],404);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    respond(['success'=>false,'message'=>'A database error occurred. Please try again.'],500);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(['success'=>false,'message'=>'Unexpected server error.'],500);
}
