<!DOCTYPE html>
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
         <nav id="clzlogo">
            <img src="clzlogo.PNG" alt="" width="90px">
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

        <section class="backgroundimage">
            <div>
                <img src="dashimage.png" class="slide" alt="Campus 1">
            </div>

            <div class="dashimage-text">
                <br><br><br>
                <h1 id="typing-animation" class="typing-animation-text"></h1>
                <h3>Ranked Among the World’s Leading Universities</h3>
                <p >At Zenz International University,
                    we redefine excellence in higher 
                    education. Recognised globally for
                    academic achievement, groundbreaking
                    research, and an international learning
                    environment, we empower students
                    to become future leaders, innovators,
                    and change-makers. Join a world-class 
                    community where ambition meets opportunity
                    and success knows no borders.</p>
            </div>
        </section>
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

       
       




   <script>
    const text = "Gen-Z International University";
    let i = 0;
    function typing(){
        if(i < text.length){
            document.getElementById("typing-animation").innerHTML += text.charAt(i);
            i++;
            setTimeout(typing, 300);
        }
    }
    typing();
   </script>
</body>
</html>