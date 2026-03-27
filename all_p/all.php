<?php
// ── DB CONFIG ─────────────────────────────────────────────────────────────────
$host     = 'localhost';
$username = 'root';
$password = 'root';
$database = 'student_course_hub';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->set_charset("utf8");

// ── UPLOAD PATH ───────────────────────────────────────────────────────────────
// Must match all.php — one central folder
define('UPLOAD_PATH', 'C:/xampp/htdocs/MyAssignment/uploads/');
define('UPLOAD_URL',  '/MyAssignment/uploads/');

if (!file_exists(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0777, true);

function uploadFile($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed) || $file['size'] > 5 * 1024 * 1024) return null;
    $name = time() . '_' . uniqid() . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $name) ? $name : null;
}

$success = $error = null;

// ── HANDLE SUBMIT ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['programme_name']        ?? '');
    $desc    = trim($_POST['programme_description'] ?? '');
    $lid     = (int)($_POST['programme_leader_id']  ?? 0);
    $level   = (int)($_POST['programme_level']      ?? 0);
    $img     = uploadFile($_FILES['programme_image'] ?? null);

    if ($name === '')  $error = "Programme name is required admin.";
    elseif ($lid === 0) $error = "Please select a programme leader.";
    elseif ($level === 0) $error = "Please select a level.";

    if (!$error) {
        // Level 1 = Undergraduate (3 years), Level 2 = Postgraduate (1 year)
        $years_count = ($level == 1) ? 3 : 1;

        $stmt = $conn->prepare(
            "INSERT INTO programmes (ProgrammeName, Description, Image, ProgrammeLeaderID, LevelID)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssii", $name, $desc, $img, $lid, $level);

        if ($stmt->execute()) {
            $programme_id = $conn->insert_id;
            $inserted = 0;

            // Build staff lookup
            $staff_map = [];
            $sr = $conn->query("SELECT StaffID, Name, image, description FROM staff");
            while ($s = $sr->fetch_assoc()) $staff_map[$s['StaffID']] = $s;

          for ($year = 1; $year <= 3; $year++) {

    // Skip unused years
    if ($level == 2 && $year > 1) continue; // Postgraduate = only Year 1
                // If Level 2 → 5 modules, else → 4 modules
                $maxModules = ($level == 2) ? 5 : 4;

                for ($sub = 1; $sub <= $maxModules; $sub++) {
                    $mname = trim($_POST["module_{$year}_{$sub}_name"] ?? '');
                   if (empty($mname) && empty($mdesc) && $mstaff_id === 0 && empty($mimg)) {
    continue;
}


$check = $conn->prepare("
    SELECT COUNT(*) 
    FROM moduledetails 
    WHERE ProgrammeID = ? AND ModuleYear = ? AND Module = ?
");
$check->bind_param("iis", $programme_id, $year, $mname);
$check->execute();
$check->bind_result($exists);
$check->fetch();
$check->close();

if ($exists > 0) continue;








           

                    $mdesc       = trim($_POST["module_{$year}_{$sub}_desc"]   ?? '');
                    $mstaff_id   = (int)($_POST["module_{$year}_{$sub}_staff"] ?? 0);
                    $mimg        = uploadFile($_FILES["module_{$year}_{$sub}_image"] ?? null);
                    $staff_name  = $staff_map[$mstaff_id]['Name']  ?? '';
                    $staff_des  = $staff_map[$mstaff_id]['description']  ?? '';
                    $staff_image = $staff_map[$mstaff_id]['image'] ?? '';

                    $mstmt = $conn->prepare(
                        "INSERT INTO moduledetails
                            (ProgrammeID, ModuleYear, Module, ModuleDescription, StaffName, StaffImage, StaffDescription, ModuleImage)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $mstmt->bind_param("iissssss",
                        $programme_id, $year, $mname, $mdesc,
                        $staff_name, $staff_image, $staff_des,  $mimg
                    );
                    if ($mstmt->execute()) $inserted++;
                }
            }

            $success = "Programme <strong>" . htmlspecialchars($name) . "</strong> created with {$inserted} modules!";
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}

// ── DATA FOR DROPDOWNS ────────────────────────────────────────────────────────
$staff_all  = [];
$sr2 = $conn->query("SELECT StaffID, Name, image, description FROM staff ORDER BY Name");
while ($s = $sr2->fetch_assoc()) $staff_all[] = $s;

$levels_all = [];

$lr = $conn->query("
    SELECT LevelID, LevelName 
    FROM levels 
    ORDER BY 
        CASE 
            WHEN LevelID = 1 THEN 1   -- Undergraduate first
            WHEN LevelID = 2 THEN 2   -- Postgraduate second
            ELSE 3
        END
");
while ($lv = $lr->fetch_assoc()) $levels_all[] = $lv;

// ── STAFF PICKER HELPER ───────────────────────────────────────────────────────
// NOTE: NO required attribute on hidden select — validation done in JS only
function renderStaffPicker($fieldName, $pickerId, $staffAll) {
    $url = UPLOAD_URL;
    echo '<div class="staff-picker" id="picker-' . $pickerId . '">';
    echo '  <div class="staff-selected" onclick="togglePicker(\'' . $pickerId . '\')">';
    echo '    <div class="staff-avatar-ph" id="' . $pickerId . '-avatar">&#128100;</div>';
    echo '    <span class="staff-selected-name ph" id="' . $pickerId . '-name">Select staff member...</span>';
    echo '    <span class="caret">&#9660;</span>';
    echo '  </div>';
    echo '  <div class="staff-dropdown" id="' . $pickerId . '-dd">';
    foreach ($staffAll as $s) {
        $imgSrc = !empty($s['image']) ? $url . htmlspecialchars($s['image']) : '';
        $imgTag = $imgSrc
            ? '<img class="staff-avatar" src="' . $imgSrc . '" alt="">'
            : '<div class="staff-avatar-ph">&#128100;</div>';
        echo '<div class="staff-option"'
            . ' data-id="'   . $s['StaffID'] . '"'
            . ' data-name="' . htmlspecialchars($s['Name'], ENT_QUOTES) . '"'
            . ' data-img="'  . $imgSrc . '"'
            . ' data-desc="' . htmlspecialchars($s['description'], ENT_QUOTES) . '"'
            . ' onclick="selectStaff(\'' . $pickerId . '\', this)">'
            . $imgTag
            . '<span class="staff-option-name">' . htmlspecialchars($s['Name']) . '</span>'
            . '</div>';
    }
    echo '  </div>';
    // Hidden select — NO required attribute (JS handles validation)
    echo '  <select name="' . $fieldName . '" id="' . $pickerId . '-sel" style="display:none">';
    echo '    <option value="0"></option>';
    foreach ($staffAll as $s) {
        echo '<option value="' . $s['StaffID'] . '">' . htmlspecialchars($s['Name']) . '</option>';
    }
    echo '  </select>';
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Programme</title>
<link rel="stylesheet" href="all.css">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,600;0,700;1,300&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">





</head>
<body>

<div class="topbar">
    <a href="#" class="brand"><span class="dot"></span> Course Hub</a>
    <a href="../programmes/programmes_show.php" class="back">&#8592; Back to Programmes</a>
</div>

<div class="ph">
    <h1>Create <em>New</em> Programme</h1>
    <p>Fill in the details below. Select the level first — it controls how many years appear.</p>
</div>

<div class="fw">

    <?php if ($success): ?>
        <div class="alert alert-s">&#9989; <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-e">&#9888; <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div id="js-error" class="alert alert-e" style="display:none"></div>

    <form method="POST" action="" enctype="multipart/form-data" id="prog-form"
          novalidate>

        <!-- PROGRAMME DETAILS -->
        <div class="sec">
            <div class="sec-hd">
                <h2>&#127891; Programme Details</h2>
                <p>Core information about this academic programme</p>
            </div>
            <div class="sec-bd">
                <div class="g2">

                    <div class="field">
                        <label>Programme Name <span class="req">*</span></label>
                        <input type="text" name="programme_name"
                               placeholder="e.g. BSc Computer Science (Mohan 59126)"
                               value="<?= htmlspecialchars($_POST['programme_name'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Level <span class="req">*</span></label>
                        <select name="programme_level" id="programme_level"
                                onchange="updateYears()">
                            <option value="0">Select Level...</option>
                            <?php foreach ($levels_all as $lv): ?>
                            <option value="<?= $lv['LevelID'] ?>"
                                <?= (isset($_POST['programme_level']) && $_POST['programme_level'] == $lv['LevelID']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lv['LevelName']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label>Programme Leader <span class="req">*</span></label>
                        <?php renderStaffPicker('programme_leader_id', 'prog-leader', $staff_all); ?>
                    </div>

                    <div class="field">
                        <label>Programme Image</label>
                        <div class="fz">
                            <div class="fz-inner">
                                <span>&#128444;</span>
                                <span id="prog-img-lbl">Click to upload (JPG, PNG — max 5MB)</span>
                            </div>
                            <input type="file" name="programme_image" accept="image/*"
                                   onchange="setLabel(this,'prog-img-lbl')">
                        </div>
                    </div>

                    <div class="field span2">
                        <label>Description</label>
                        <textarea name="programme_description"
                                  placeholder="Brief overview..."><?= htmlspecialchars($_POST['programme_description'] ?? '') ?></textarea>
                    </div>

                </div>
            </div>
        </div>

        <!-- LEVEL INFO -->
        <div id="level-info" class="level-info" style="display:none">
            <strong>Programme structure:</strong> <span id="level-txt"></span>
        </div>

        <!-- YEAR 1 -->
        <div class="yb" id="yb-1">
            <div class="yb-hd" onclick="toggleYear(1)">
                <span class="pill y1">Year 1</span>
                <h3>First Year Modules</h3>
                <p>4 modules</p>
                <div class="ytog">&#9660;</div>
            </div>
            <div class="yb-body">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                <div class="mc y1">
                    <div class="mod-num">Module <?= $s ?></div>
                    <div class="field">
                        <label>Module Name</label>
                        <input type="text" name="module_1_<?= $s ?>_name"
                               placeholder="e.g. Introduction to Programming">
                    </div>
                    <div class="field">
                        <label>Description</label>
                        <textarea name="module_1_<?= $s ?>_desc" rows="2"
                                  placeholder="What will students learn?"></textarea>
                    </div>
                    <div class="field">
                        <label>Staff Member</label>
                        <?php renderStaffPicker("module_1_{$s}_staff", "m1s{$s}", $staff_all); ?>

                            <!-- NEW: Staff description -->
                             <div id="m1s<?= $s ?>-desc" style="margin-top:6px; font-size:12px; color:#6b6655;">
                                Select a staff member to see description
                            </div>
                    </div>
                    <div class="field">
                        <label>Module Image</label>
                        <div class="fz">
                            <div class="fz-inner">
                                <span>&#128206;</span>
                                <span id="m1i<?= $s ?>-lbl">Upload image</span>
                            </div>
                            <input type="file" name="module_1_<?= $s ?>_image" accept="image/*"
                                   onchange="setLabel(this,'m1i<?= $s ?>-lbl')">
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- YEAR 2 -->
        <div class="yb hidden" id="yb-2">
            <div class="yb-hd" onclick="toggleYear(2)">
                <span class="pill y2">Year 2</span>
                <h3>Second Year Modules</h3>
                <p>4 modules</p>
                <div class="ytog">&#9660;</div>
            </div>
            <div class="yb-body">
                <?php for ($s = 1; $s <= 4; $s++): ?>
                <div class="mc y2">
                    <div class="mod-num">Module <?= $s ?></div>
                    <div class="field">
                        <label>Module Name</label>
                        <input type="text" name="module_2_<?= $s ?>_name"
                               placeholder="e.g. Algorithms & Data Structures">
                    </div>
                    <div class="field">
                        <label>Description</label>
                        <textarea name="module_2_<?= $s ?>_desc" rows="2"
                                  placeholder="What will students learn?"></textarea>
                    </div>
                    <div class="field">
                        <label>Staff Member</label>
                        <?php renderStaffPicker("module_2_{$s}_staff", "m2s{$s}", $staff_all); ?>
                        <div id="m2s<?= $s ?>-desc" style="margin-top:6px; font-size:12px; color:#6b6655;">
                            Select a staff member to see description
                        </div>
                    </div>
                    <div class="field">
                        <label>Module Image</label>
                        <div class="fz">
                            <div class="fz-inner">
                                <span>&#128206;</span>
                                <span id="m2i<?= $s ?>-lbl">Upload image</span>
                            </div>
                            <input type="file" name="module_2_<?= $s ?>_image" accept="image/*"
                                   onchange="setLabel(this,'m2i<?= $s ?>-lbl')">
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- YEAR 3 -->
        <div class="yb hidden" id="yb-3">
            <div class="yb-hd" onclick="toggleYear(3)">
                <span class="pill y3">Year 3</span>
                <h3>Third Year Modules</h3>
                <p>4 modules</p>
                <div class="ytog">&#9660;</div>
            </div>
            <div class="yb-body">
                <?php for ($s = 1; $s <= 4; $s++): ?>
                <div class="mc y3">
                    <div class="mod-num">Module <?= $s ?></div>
                    <div class="field">
                        <label>Module Name</label>
                        <input type="text" name="module_3_<?= $s ?>_name"
                               placeholder="e.g. Final Year Project">
                    </div>
                    <div class="field">
                        <label>Description</label>
                        <textarea name="module_3_<?= $s ?>_desc" rows="2"
                                  placeholder="What will students learn?"></textarea>
                    </div>
                    <div class="field">
                        <label>Staff Member</label>
                        <?php renderStaffPicker("module_3_{$s}_staff", "m3s{$s}", $staff_all); ?>
                        <div id="m3s<?= $s ?>-desc" style="margin-top:6px; font-size:12px; color:#6b6655;">
                            Select a staff member to see description</div>
                        </div>
                    <div class="field">
                        <label>Module Image</label>
                        <div class="fz">
                            <div class="fz-inner">
                                <span>&#128206;</span>
                                <span id="m3i<?= $s ?>-lbl">Upload image</span>
                            </div>
                            <input type="file" name="module_3_<?= $s ?>_image" accept="image/*"
                                   onchange="setLabel(this,'m3i<?= $s ?>-lbl')">
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- SUBMIT BAR -->
        <div class="sub-bar">
            <div class="sub-info">
                <strong>Ready to submit?</strong>
                <span id="sub-txt">Select a level to see the programme structure.</span>
            </div>
            <button type="button" class="btn-sub" onclick="submitForm()">
                &#127919;&nbsp; Create Programme
            </button>
        </div>

    </form>
</div>

<script>
// ── YEAR TOGGLE ───────────────────────────────────────────────────────────────
function toggleYearInputs(year, enable) {
    document.querySelectorAll('#yb-' + year + ' input, #yb-' + year + ' textarea, #yb-' + year + ' select')
        .forEach(el => el.disabled = !enable);
}






// ── LEVEL → SHOW/HIDE YEARS ───────────────────────────────────────────────────
function updateYears() {
    const val = parseInt(document.getElementById('programme_level').value);
    const yb2 = document.getElementById('yb-2');
    const yb3 = document.getElementById('yb-3');
    const info = document.getElementById('level-info');
    const txt  = document.getElementById('level-txt');
    const sub  = document.getElementById('sub-txt');

    // Show 5th module only for postgraduate
    const isPG = (val === 2);

    document.querySelectorAll('[name*="_5_name"]').forEach(el => {
    el.closest('.mc').style.display = isPG ? 'block' : 'none';
});




if (val === 2) { // Postgraduate
    yb2.classList.add('hidden');
    yb3.classList.add('hidden');

    toggleYearInputs(2, false);
    toggleYearInputs(3, false);

} else if (val === 1) { // Undergraduate
    yb2.classList.remove('hidden');
    yb3.classList.remove('hidden');

    toggleYearInputs(2, true);
    toggleYearInputs(3, true);
}
}

// ── FILE LABEL ────────────────────────────────────────────────────────────────
function setLabel(input, id) {
    const el = document.getElementById(id);
    if (el && input.files.length > 0) {
        el.textContent = '✓ ' + input.files[0].name;
        el.style.color = '#1a7c6e';
    }
}

// ── STAFF PICKER ──────────────────────────────────────────────────────────────
function togglePicker(id) {
    const p = document.getElementById('picker-' + id);
    const open = p.classList.contains('open');
    document.querySelectorAll('.staff-picker.open').forEach(x => x.classList.remove('open'));
    if (!open) p.classList.add('open');
}

function selectStaff(id, opt) {
    const p    = document.getElementById('picker-' + id);
    const nameEl = document.getElementById(id + '-name');
    const avEl   = document.getElementById(id + '-avatar');
    const sel    = document.getElementById(id + '-sel');
    const descEl = document.getElementById(id + '-desc');
    if (descEl) {
    descEl.textContent = opt.dataset.desc || 'No description available';
    }



    sel.value = opt.dataset.id;
    nameEl.textContent = opt.dataset.name;
    nameEl.classList.remove('ph');

    // Update avatar
    if (opt.dataset.img) {
        let img = document.createElement('img');
        img.className = 'staff-avatar';
        img.id = id + '-avatar';
        img.src = opt.dataset.img;
        avEl.replaceWith(img);
    }

    // Mark selected row
    p.querySelectorAll('.staff-option').forEach(o => o.classList.remove('sel'));
    opt.classList.add('sel');

    // Remove error state
    p.classList.remove('error');
    p.classList.remove('open');
}

// Close pickers on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.staff-picker'))
        document.querySelectorAll('.staff-picker.open').forEach(p => p.classList.remove('open'));
});

// ── FORM SUBMIT ───────────────────────────────────────────────────────────────
function submitForm() {
    const errBox = document.getElementById('js-error');
    errBox.style.display = 'none';
    let errors = [];

    // 1. Programme name
    const pname = document.querySelector('[name=programme_name]').value.trim();
    if (!pname) errors.push('Programme name is required.');

    // 2. Level
    const level = parseInt(document.getElementById('programme_level').value);
    if (!level) errors.push('Please select a level.');

    // 3. Programme leader
    const leaderSel = document.getElementById('prog-leader-sel');
    if (!leaderSel || !leaderSel.value || leaderSel.value === '0') {
        errors.push('Please select a programme leader.');
        document.getElementById('picker-prog-leader').classList.add('error');
    }

    // 4. Year 1 modules — at least 1 module name required
    let y1count = 0;
    for (let s = 1; s <= 4; s++) {
        const mn = document.querySelector('[name=module_1_' + s + '_name]');
        if (mn && mn.value.trim()) y1count++;
    }
    if (y1count === 0) errors.push('Please fill in at least one Year 1 module name.');

    if (errors.length > 0) {
        errBox.innerHTML = '&#9888; ' + errors.join('<br>&#9888; ');
        errBox.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    // All good — submit
    document.getElementById('prog-form').submit();
}

// Init on load
updateYears();
</script>
</body>
</html>
<?php $conn->close(); ?>

