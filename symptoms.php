<?php
require 'includes/dbconn.php';
$email = $_GET['email'] ?? '';
if (!$email) { header('Location: register.php'); exit; }

// Get user_id and role
$q = mysqli_prepare($connection, "SELECT user_id, role FROM users WHERE email = ?");
mysqli_stmt_bind_param($q, 's', $email);
mysqli_stmt_execute($q);
mysqli_stmt_store_result($q);
mysqli_stmt_bind_result($q, $user_id, $role);
mysqli_stmt_fetch($q);
mysqli_stmt_free_result($q);
mysqli_stmt_close($q);
if (!$user_id || $role !== 'patient') { header('Location: register.php'); exit; }

// Handle POST save
if($_SERVER['REQUEST_METHOD']==='POST'){
    $description = $_POST['symptomText'] ?? '';
    $body_area = $_POST['body_area'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $severity = isset($_POST['severity']) ? intval($_POST['severity']) : null;
    $presets = $_POST['presets'] ?? [];

    // Delete existing symptom rows
    $del = mysqli_prepare($connection, 'DELETE FROM symptoms WHERE user_id=?');
    mysqli_stmt_bind_param($del,'i',$user_id);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);

    // Insert new symptom row
    $ins = mysqli_prepare($connection, 'INSERT INTO symptoms (user_id, description, body_area, duration, severity) VALUES (?,?,?,?,?)');
    mysqli_stmt_bind_param($ins, 'isssi', $user_id, $description, $body_area, $duration, $severity);
    mysqli_stmt_execute($ins);
    mysqli_stmt_close($ins);

    // Clear previous preset links
    $delp = mysqli_prepare($connection,'DELETE FROM user_preset_symptoms WHERE user_id=?');
    mysqli_stmt_bind_param($delp,'i',$user_id);
    mysqli_stmt_execute($delp);
    mysqli_stmt_close($delp);

    // Upsert preset names then link
    if(!empty($presets)){
        foreach($presets as $p){
            // Ensure preset exists
            $up = mysqli_prepare($connection, 'INSERT INTO preset_symptoms (name) VALUES (?) ON DUPLICATE KEY UPDATE name=name');
            mysqli_stmt_bind_param($up,'s',$p);
            mysqli_stmt_execute($up);
            mysqli_stmt_close($up);

            // Get id
            $ps = mysqli_prepare($connection, 'SELECT preset_symptom_id FROM preset_symptoms WHERE name=?');
            mysqli_stmt_bind_param($ps,'s',$p);
            mysqli_stmt_execute($ps);
            mysqli_stmt_store_result($ps);
            mysqli_stmt_bind_result($ps,$pid);
            if(mysqli_stmt_fetch($ps)){
                mysqli_stmt_free_result($ps);
                mysqli_stmt_close($ps);
                $link = mysqli_prepare($connection,'INSERT INTO user_preset_symptoms (user_id, preset_symptom_id) VALUES (?,?)');
                mysqli_stmt_bind_param($link,'ii',$user_id,$pid);
                mysqli_stmt_execute($link);
                mysqli_stmt_close($link);
            } else {
                mysqli_stmt_free_result($ps);
                mysqli_stmt_close($ps);
            }
        }
    }

    // Run AI analysis after saving symptoms
    if ($nav === 'next') {
        // Make AJAX call to run AI analysis
        $ai_url = 'run_ai_analysis.php?email=' . urlencode($email);
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 30
            ]
        ]);
        
        $ai_result = @file_get_contents($ai_url, false, $context);
        if ($ai_result === false) {
            // Log error but don't stop the flow
            error_log("AI analysis failed for user: " . $email);
        }
    }

    $nav = $_POST['nav'] ?? 'next';
    $next = 'medical_history.php?email='.urlencode($email);
    $prev = 'register.php';
    header('Location: '.($nav==='prev' ? $prev : $next));
    exit;
}

// Prefill on GET
$description=''; $body_area_csv=''; $duration=''; $severity=''; $preset_values=[];
$sq = mysqli_prepare($connection, 'SELECT description, body_area, duration, severity FROM symptoms WHERE user_id=? ORDER BY created_at DESC LIMIT 1');
mysqli_stmt_bind_param($sq,'i',$user_id);
mysqli_stmt_execute($sq);
mysqli_stmt_store_result($sq);
mysqli_stmt_bind_result($sq,$desc,$areas,$dur,$sev);
if(mysqli_stmt_fetch($sq)){
    $description = $desc ?? '';
    $body_area_csv = $areas ?? '';
    $duration = $dur ?? '';
    $severity = $sev ?? '';
}
mysqli_stmt_free_result($sq);
mysqli_stmt_close($sq);

$pq = mysqli_prepare($connection, 'SELECT ps.name FROM user_preset_symptoms ups JOIN preset_symptoms ps ON ups.preset_symptom_id=ps.preset_symptom_id WHERE ups.user_id=?');
mysqli_stmt_bind_param($pq,'i',$user_id);
mysqli_stmt_execute($pq);
mysqli_stmt_store_result($pq);
mysqli_stmt_bind_result($pq,$pname);
while(mysqli_stmt_fetch($pq)) $preset_values[] = $pname;
mysqli_stmt_free_result($pq);
mysqli_stmt_close($pq);

$areasActive = array_filter(array_map('trim', explode(',', $body_area_csv)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Symptoms</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="2">
            <h2>2. Symptoms</h2>
            <form id="pageForm" method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
                <input type="hidden" id="body_area" name="body_area" value="<?php echo htmlspecialchars($body_area_csv); ?>" />
                <input type="hidden" id="nav" name="nav" value="next" />

                <label>Describe your symptoms (free text)</label>
                <textarea id="symptomText" name="symptomText" placeholder="e.g. Chest pain and shortness of breath..."><?php echo htmlspecialchars($description); ?></textarea>

                <div>
                    <label>Body area (select)</label>
                    <div class="checkbox-grid" id="bodyAreas">
                        <?php
                        $allAreas = ['head'=>'Head','chest'=>'Chest','abdomen'=>'Abdomen','limbs'=>'Limbs','skin'=>'Skin','other'=>'Other'];
                        foreach($allAreas as $key=>$label){
                            $active = in_array($key, $areasActive) ? ' active' : '';
                            echo '<div class="symptom-chip'.$active.'" data-area="'.htmlspecialchars($key).'">'.htmlspecialchars($label)."</div>";
                        }
                        ?>
                    </div>
                </div>

                <div>
                    <label>Preset symptoms (select all that apply)</label>
                    <div class="checkbox-grid" id="symptomOptions">
                        <?php
                        $opts = ['pain'=>'Pain','fever'=>'Fever','dizziness'=>'Dizziness','nausea'=>'Nausea/Vomiting','breath'=>'Shortness of breath','rash'=>'Rash'];
                        foreach($opts as $val=>$text){
                            $checked = in_array($val,$preset_values) ? ' checked' : '';
                            echo '<label><input type="checkbox" name="presets[]" value="'.htmlspecialchars($val).'"'.$checked.'> '.htmlspecialchars($text).'</label>';
                        }
                        ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <label>Duration (hours / days)</label>
                        <input type="text" id="duration" name="duration" placeholder="e.g. 2 days" value="<?php echo htmlspecialchars($duration); ?>" />
                    </div>
                    <div class="col">
                        <label>Severity (1-10)</label>
                        <input type="number" id="severity" name="severity" min="0" max="10" value="<?php echo htmlspecialchars($severity); ?>" />
                    </div>
                </div>

                <div>
                    <label>Upload image or file (optional)</label>
                    <input type="file" id="attachment" accept="image/*,application/pdf" />
                    <div class="file-list" id="fileList"></div>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>