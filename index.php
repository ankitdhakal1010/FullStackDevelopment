<?php 

    require_once 'functions.php';
    require_once 'functions.php';

    $Courses = [[
        "title" => "Web Development",
        "discription" => "Learn HTML, CSS and JavaScript.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
        "catagories" => ["level" => "beginner","length" => "6 weeks"]
    ],
    [
        "title" => "Programming",
        "discription" => "Learn Python and Java programming.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
         "catagories" => ["level" => "Advance", "length" => "12 weeks"]
    ],
    [
        "title" => "Artificial Intelligence",
        "discription" => "Learn about AI and machine learning.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
        "catagories" => ["level" => "Intermediate", "length" => "8 weeks"]
    ]

];
$beginnerCourses = getCoursesByLevel($Courses, "beginner");
$courseSummaries = getCourseSummaries($Courses);
$totalWeeks = getTotalWeeks($Courses);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <nav>
            <h1>Ankit Dada</h1>

            <section id="navigation">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#details">Details</a>
            </section>
        </nav>
    </header>

    <main>

        
        <section id="home">
            <h2>Welcome to StudyHub</h2><br>

          <figure>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2mnn4v8C8BfmqpQdie2LbyZ4C4R9Af_f0Rw-d3uFpSIPbPWBBUmeortvv&s=10" alt="Student studying">
                <figcaption>Learn something new every day.</figcaption>
            </figure>
        </section>

      
        <section id="details">
            <h2>About Herald College</h2><br>
            <p>
                Herald College Kathmandu provides UK university
                education in IT and Business. Students learn through
                practical projects, research and activities.
            </p>
        </section>

        
        <section id="courses">
                <h2>Our Courses</h2>



            <div class="cards">

            <?php foreach ($beginnerCourses as $course): ?>
    <article>
        <h3><?= $course["title"] ?></h3>
        <p><?= $course["discription"] ?></p>
        <span>Level: <?= $course["catagories"]["level"] ?></span>
        <a href="<?= $course["link"] ?>" target="_blank">Learn more</a> 
    </article>
<?php endforeach; ?>


<div class="map">
<h2>Course at a glance</h2>
<ul>
    <?php foreach ($courseSummaries as $summary): ?>
        <li><?= $summary ?></li>
    <?php endforeach; ?>
</ul>
<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
</div>

<!-- 
                <article>
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS and JavaScript.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article>

                <article>
                    <h3>Programming</h3>
                    <p>Learn Python and Java programming.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article>

                <article>
                    <h3>Artificial Intelligence</h3>
                    <p>Learn about AI and machine learning.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article>
 -->
            </div>
        </section>

     
       <section id="resources">
            <h2>Study Resources</h2>

            <ul>
                <li>Programming Notes</li>
                <li>Online Tutorials</li>
                <li>Practice Questions</li>
                <li>Study Materials</li>
            </ul>

        </section>

        <aside>
            <h2>Study Tips</h2>
            <ol>
                <li>Study every day.</li>
                <li>Practise coding.</li>
                <li>Complete assignments.</li>
                <li>Manage your time.</li>
            </ul>
            <br><br>
        </aside>

        
        <section id="media">
            <h2>Learning Videos and Audio</h2>

            
            <video controls width="300">
                <source src="Untitled design.mp4" type="video/mp4">
            </video>

            <h3>Audio Lesson</h3>
            <audio controls>
                <source src="mixkit-arcade-retro-game-over-213.mp3" type="audio/mpeg">
            </audio>
        </section>

  

    </main>

    
    <footer>
        <p>&copy; 2026 Ankit Dada | Herald College Kathmandu</p>
    </footer>
</body>
</html>
