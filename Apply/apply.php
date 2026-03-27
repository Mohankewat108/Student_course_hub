<?php
require_once "apply_dbconnection.php";

/* Get programmes from database */
$sql = "SELECT ProgrammeID, ProgrammeName FROM Programmes";
$stmt = $pdo->query($sql);
$programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZIU</title>
   <link rel="icon" type="image/png" href="clzlogo.PNG">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="responsive.css">
</head>
<body>
<main>

<!-- ✅ KEEP THIS NAV -->
<nav id="clzlogo">
    <a href="../college/index.php"><img src="clzlogo.PNG" alt="" width="90px"></a>
    <div class="wrap">
        <h1 class="zui">Gen Z</h1>
    </div>
    <section id="panne">
        <a href="../course_list/all.php"><button class="dropdown">COURSES</button></a>
        <button class="dropdown">STUDY</button>
        <button class="dropdown">INTERNATIONAL</button>
        <button class="dropdown">RESEARCH</button> 
        <button class="dropdown">BUSINESS</button>
    </section>
</nav>



<!-- =========================
     APPLY FORM SECTION
========================= -->
<div class="apply_container">
    <form action="apply_insert.php" method="post">
        <fieldset class="apply_insert">
            <legend>Apply for Programme</legend>

            <label>Your Name</label>
            <input type="text" name="StudentName" placeholder="Full Name" required><br><br>

            <label>Email</label>
            <input type="email" name="Email" placeholder="example@gmail.com" required><br><br>

            <label>Select Programme</label>
            <select name="ProgrammeID" required>
                <option value="">-- Select Programme --</option>
                <?php
                foreach($programmes as $p){
                    echo "<option value='{$p['ProgrammeID']}'>{$p['ProgrammeName']}</option>";
                }
                ?>
            </select>
            <br><br>

            <button type="submit">Submit</button>
        </fieldset>
    </form>
</div>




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