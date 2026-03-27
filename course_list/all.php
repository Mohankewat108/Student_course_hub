<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "programmes_dbconnection.php";

// ── Define consistent paths ─────────────────────────────────
define('PROG_IMG_PATH',  '/MyAssignment/uploads/');
define('STAFF_IMG_PATH', '/MyAssignment/uploads/');
define('MOD_IMG_PATH',   '/MyAssignment/uploads/'); 
define('UPLOAD_SERVER_PATH', 'C:/xampp/htdocs/MyAssignment/uploads/');

// ── Improved image function with better debugging ───────────
function getImage($filename, $urlPath, $alt = '', $width = '100', $height = '') {
    $sizeAttr = '';
    if ($width)  $sizeAttr .= " width='{$width}'";
    if ($height) $sizeAttr .= " height='{$height}'";

    // If no filename, show placeholder
    if (empty($filename)) {
        return "<div class='no-image' style='width:{$width}px; height:" . ($height ?: $width) . "px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; border:1px solid #ddd;'>No Image</div>";
    }

    // Clean filename (remove any path)
    $filename = basename($filename);
    $fullPath = UPLOAD_SERVER_PATH . $filename;

    // Check if file exists
    if (file_exists($fullPath)) {
        return "<img src='{$urlPath}" . rawurlencode($filename) . "' alt='" . htmlspecialchars($alt) . "'{$sizeAttr} style='object-fit:cover;'>";
    } else {
        // File doesn't exist - show error
        return "<div class='image-error' style='width:{$width}px; height:" . ($height ?: $width) . "px; background:#ffeeee; display:flex; align-items:center; justify-content:center; border:1px solid red; color:red; font-size:12px;'>Missing: " . htmlspecialchars($filename) . "</div>";
    }
}

// ── Query ─────────────────────────────────────────────────────
$sql = "SELECT
    p.ProgrammeID,
    p.ProgrammeName,
    p.Description        AS ProgrammeDescription,
    p.Image              AS ProgrammeImage,
    leader.Name          AS ProgrammeLeaderName,
    leader.image         AS ProgrammeLeaderImage,
    leader.description   AS ProgrammeLeaderDescription,
    md.ModuleYear,
    md.ModuleImage,
    md.Module,
    md.ModuleDescription,
    md.StaffName,
    md.StaffImage,
    md.StaffDescription
FROM moduledetails md
JOIN programmes p    ON md.ProgrammeID = p.ProgrammeID
JOIN staff leader    ON p.ProgrammeLeaderID = leader.StaffID
ORDER BY p.ProgrammeID, md.ModuleYear, md.Module";

try {
    $stmt    = $pdo->query($sql);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<p style='color:red'><strong>Database error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZIU</title>
    <link rel="icon" type="image/png" href="clzlogo.PNG">
    <link rel="stylesheet" href="all.css">
</head>
<body>
 <main>
            <nav id="clzlogo">
            <a href="../college/index.php"><img src="clzlogo.PNG" alt="" width="90px"></a>

            <div class="wrap">
                <h1 class="zui">Gen Z</h1>
            </div>
            <section id="panne">
             <a href="../apply/apply.php"><button class="dropdown">APPLY</button></a>
                <a href="../course_list/all.php"><button class="dropdown">COURSES</button></a>
                <button class="dropdown">STUDY</button>
                <button class="dropdown">INTERNATIONAL</button>
                <button class="dropdown">RESEARCH</button> 
                
            </section>
        </nav>

<?php if (empty($records)): ?>
    <p>No modules found.</p>
<?php else:
    $currentProgramme = null;
    $currentYear = null;

    foreach ($records as $row):
        // Programme section
        if ($row['ProgrammeName'] !== $currentProgramme):
            if ($currentProgramme !== null) echo "</div></section>";
            $currentProgramme = $row['ProgrammeName'];
            $currentYear = null;

            // Programme image (size: 200x150)
            $progImgHtml = getImage($row['ProgrammeImage'], PROG_IMG_PATH, $row['ProgrammeName'], '200', '150');
            
            // Programme leader image (size: 60x60 circular)
            $leaderImgHtml = getImage($row['ProgrammeLeaderImage'], STAFF_IMG_PATH, $row['ProgrammeLeaderName'], '60', '60');

            $leaderDesc = (!empty($row['ProgrammeLeaderDescription']) && strlen($row['ProgrammeLeaderDescription']) < 200)
                ? "<p>" . htmlspecialchars($row['ProgrammeLeaderDescription']) . "</p>"
                : '';

            echo "
            <section class='programme-section'>
                <div class='programme-header'>
                    <div>{$progImgHtml}</div>
                    <div>
                        <h1>" . htmlspecialchars($row['ProgrammeName']) . "</h1>
                        <p>" . htmlspecialchars($row['ProgrammeDescription']) . "</p>
                        <div style='display:flex; align-items:center; gap:15px; margin-top:15px;'>
                            {$leaderImgHtml}
                            <div>
                                <b>Programme Leader:</b> " . htmlspecialchars($row['ProgrammeLeaderName']) . "
                                {$leaderDesc}
                            </div>
                        </div>
                    </div>
                </div>
            ";
        endif;

        // Year section
        if ($row['ModuleYear'] !== $currentYear):
            if ($currentYear !== null) echo "</div>";
            $currentYear = $row['ModuleYear'];
            echo "<h2>Year {$currentYear}</h2>";
            echo "<div class='module-grid'>";
        endif;

        // Module card
        $moduleImgHtml = getImage($row['ModuleImage'], MOD_IMG_PATH, $row['Module'], '150', '100');
        $staffImgHtml = getImage($row['StaffImage'], STAFF_IMG_PATH, $row['StaffName'], '50', '50');

        $staffDesc = (!empty($row['StaffDescription']) && strlen($row['StaffDescription']) < 200)
            ? "<p style='margin-top:5px; font-size:12px; color:#666;'>" . htmlspecialchars($row['StaffDescription']) . "</p>"
            : '';

        echo "
        <div class='module-card'>
            <div style='text-align:center;'>{$moduleImgHtml}</div>
            <div>
                <h3 style='margin:10px 0;'>" . htmlspecialchars($row['Module']) . "</h3>
                <p style='color:#666; line-height:1.5;'>" . htmlspecialchars($row['ModuleDescription']) . "</p>
            </div>
            <div style='display:flex; align-items:center; gap:15px; margin-top:15px; padding-top:15px; border-top:1px solid #eee;'>
                <div>{$staffImgHtml}</div>
                <div>
                    <b>" . htmlspecialchars($row['StaffName']) . "</b>
                    {$staffDesc}
                </div>
            </div>
        </div>";
    endforeach;

    if ($currentYear !== null) echo "</div>";
    if ($currentProgramme !== null) echo "</section>";
endif; ?>

</main>

  
    <footer class="last">
        <section class="last-part">
            <div class="last-footer">
                <button>
                <img src="clzlogo.png" alt="" width="60px">
                </button>

                <div class="socialmedialogo">
                    <button class="social-media-logo" data-name="Facebook">
                        <img src="icons8-facebook-48.png" alt="" width="30px"> 
                        <span class="border-dot"></span>
                    </button>

                    <button class="social-media-logo" data-name="Instagram">
                        <img src="icons8-instagram-94.png" alt=""  width="30px"> 
                        <span class="border-dot"></span>
                    </button>
                    
                    <button class="social-media-logo" data-name="LinkedIn">
                         <img src="icons8-linkedin-48.png" alt=""  width="30px">
                         <span class="border-dot"></span>
                    </button>
                    
                    <button class="social-media-logo" data-name="YouTube">
                        <img src="icons8-youtube-48.png" alt=""  width="30px">
                        <span class="border-dot"></span>
                    </button>
                </div>  
            </div>
            <div class="last-footer">
                <button>Supportteam@gmail.com</button>
                <button>71565497</button>
                <button>admissions@zui.edu</button>
                <button>Campus Location</button>
                <button>Contact Us</button>
            </div>

            <div class="last-footer">
                <button>Employment at ZUI</button>
                <button>Event Spaces</button>
                <button>Faculty Directory</button>
                <button>Trustees</button>
                <button>Privacy Policy</button>
            </div>

            <div class="last-footer">
                <button>Faculty & Staff Intranet</button>
                <button>Accreditation</button>
                <button>Harassment/Discrimination Policy</button>
                <button>Web Accessibility Statement</button>
                <button>Institutional Review Board</button>
            </div>
        </section>
    </footer>
</body>
</html>