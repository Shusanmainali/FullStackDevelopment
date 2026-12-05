
<?php

require_once 'functions.php';
require_once 'functions.php';


$featuredCourses = [

    [
        "title" => "Web Design Fundamentals",
        "description" => "Build real web pages with HTML and CSS. Learn semantic markup, Flexbox, Grid and responsive design step by step.",
        "image" => "images/code.webp",
        "alt" => "Code editor window showing HTML angle brackets",
        "category" => [
            "Name" => "Computing",
            "Level" => "Beginner",
            "Length" => 6,
            "Modules" => 8,
            "Color" => "tag-blue"
        ],
        "featured" => true
    ],

    [
        "title" => "Algebra & Functions",
        "description" => "Equations, graphs and functions explained with worked examples.",
        "image" => "images/math.webp",
        "alt" => "Graph with a rising curve and mathematical symbols",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Intermediate",
            "Length" => 4,
            "Modules" => 6,
            "Color" => "tag-green"
        ],
        "featured" => false
    ],

    [
        "title" => "Introduction to Physics",
        "description" => "Motion, energy and atoms, with simple experiments you can try at home.",
        "image" => "images/science.webp",
        "alt" => "Diagram of an atom with electron orbits",
        "category" => [
            "Name" => "Science",
            "Level" => "Beginner",
            "Length" => 5,
            "Modules" => 7,
            "Color" => "tag-orange"
        ],
        "featured" => false
    ],

    [
        "title" => "Essay Writing Skills",
        "description" => "Plan, structure and polish essays that earn top marks.",
        "image" => "images/literature.webp",
        "alt" => "An open book with lines of text",
        "category" => [
            "Name" => "English",
            "Level" => "Beginner",
            "Length" => 3,
            "Modules" => 5,
            "Color" => "tag-yellow"
        ],
        "featured" => false
    ]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="StudyNest – a student learning resource platform with courses, study materials, tutorials and multimedia lessons.">

    <title>StudyNest | Student Learning Resources</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header">

        <div class="header-inner">

            <a href="#home" class="brand">
                <span class="brand-mark">SN</span>
                <span class="brand-text">Study<strong>Nest</strong></span>
            </a>

            <!-- Mobile Menu -->
            <input type="checkbox" id="nav-toggle" class="nav-toggle">

            <label for="nav-toggle" class="nav-toggle-label" aria-label="Open menu">
                <span></span>
                <span></span>
                <span></span>
            </label>

            <nav class="main-nav" aria-label="Main navigation">

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#media">Media Lessons</a></li>
                    <li><a href="#tips">Study Tips</a></li>
                    <li><a href="#contact" class="nav-cta">Contact</a></li>
                </ul>

            </nav>

        </div>

    </header>


   
    <section id="home" class="hero">

        <div class="hero-text">

            <p class="eyebrow">Free learning resources for every student</p>

            <h1>Learn smarter, not harder.</h1>

            <p>
                StudyNest brings notes, tutorials, practice papers,
                video lessons and podcasts together in one place,
                so you can spend less time searching and more time learning.
            </p>

            <div class="hero-actions">

                <a href="#courses" class="btn btn-primary">Browse Courses</a>

                <a href="#media" class="btn btn-outline">Watch a Lesson</a>

            </div>

            <ul class="hero-stats">

                <li><strong>120+</strong> Study guides</li>

                <li><strong>45</strong> Video lessons</li>

                <li><strong>8k</strong> Students</li>

            </ul>

        </div>

        <figure class="hero-figure">

            <img
                src="images/hero.webp"
                alt="Illustration of a colourful stack of textbooks on a shelf beneath a rising sun"
            >

            <figcaption>Your digital bookshelf, open 24/7.</figcaption>

        </figure>

    </section>


    
    <div class="page-layout">

        <main class="main-content">


            
            <section id="courses" class="section">

                <header class="section-head">

                    <h2>Featured Courses</h2>

                    <p>Self-paced modules designed by teachers and top students.</p>

                </header>


                <!-- FEATURED COURSES USING FOREACH -->
                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="card course-card <?= $course["featured"] ? "featured" : "" ?>">

                            <figure>

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <?php if ($course["featured"]): ?>

                                    <figcaption>Most popular this term</figcaption>

                                <?php endif; ?>

                            </figure>

                            <div class="card-body">

                                <span class="tag <?= $course["category"]["Color"] ?>">

                                    <?= htmlspecialchars($course["category"]["Name"]) ?>

                                </span>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <ul class="meta">

                                    <li>
                                        <?= $course["category"]["Modules"] ?> modules
                                    </li>

                                    <li>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </li>

                                    <li>
                                        <?= formatDuration($course["category"]["Length"]) ?>
                                    </li>

                                </ul>

                                <a href="#" class="btn btn-small">Start course</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <section class="section">

                    <header class="section-head">

                        <h2>Beginner Courses</h2>

                        <p>Courses suitable for students who are just starting.</p>

                    </header>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="card course-card">

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <div class="card-body">

                                    <span class="tag <?= $course["category"]["Color"] ?>">

                                        <?= htmlspecialchars($course["category"]["Name"]) ?>

                                    </span>

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                    <p><?= htmlspecialchars($course["description"]) ?></p>

                                    <ul class="meta">

                                        <li>
                                            <?= $course["category"]["Modules"] ?> modules
                                        </li>

                                        <li>
                                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                                        </li>

                                        <li>
                                            <?= formatDuration($course["category"]["Length"]) ?>
                                        </li>

                                    </ul>

                                    <a href="#" class="btn btn-small">Start course</a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <section class="section">

                    <header class="section-head">

                        <h2>Course at a Glance</h2>

                        <p>A quick overview of all available courses.</p>

                    </header>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= htmlspecialchars($summary) ?></li>

                        <?php endforeach; ?>

                    </ul>

                </section>


                <section class="section">

                    <header class="section-head">

                        <h2>Total Study Time</h2>

                        <p>
                            Total study time:
                            <strong><?= $totalWeeks ?> weeks</strong>
                        </p>

                    </header>

                </section>

            </section>


            <section id="resources" class="section">

                <header class="section-head">

                    <h2>Study Materials &amp; Resources</h2>

                    <p>
                        Download notes, practise with past papers
                        and explore trusted external sites.
                    </p>

                </header>

                <div class="resource-list">

                    <article class="resource">

                        <div class="resource-icon" aria-hidden="true">📄</div>

                        <div>
                            <h3>Lecture Notes</h3>
                            <p>Clear summary notes for every module, ready to print.</p>
                        </div>

                        <a href="#" class="resource-link">View notes →</a>

                    </article>


                    <article class="resource">

                        <div class="resource-icon" aria-hidden="true">📝</div>

                        <div>
                            <h3>Practice Papers</h3>
                            <p>Past exam questions with full marking schemes.</p>
                        </div>

                        <a href="#" class="resource-link">Practise now →</a>

                    </article>


                    <article class="resource">

                        <div class="resource-icon" aria-hidden="true">🧠</div>

                        <div>
                            <h3>Flashcard Sets</h3>
                            <p>Quick revision cards for key terms and formulas.</p>
                        </div>

                        <a href="#" class="resource-link">Open flashcards →</a>

                    </article>


                    <article class="resource">

                        <div class="resource-icon" aria-hidden="true">📚</div>

                        <div>
                            <h3>Reading Lists</h3>
                            <p>Recommended books and articles for each subject.</p>
                        </div>

                        <a href="#" class="resource-link">See list →</a>

                    </article>

                </div>


                <h3 class="sub-heading">Trusted external resources</h3>

                <ul class="external-links">

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">
                            MDN Web Docs
                        </a>
                        – the reference for HTML, CSS and JavaScript
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                            Khan Academy
                        </a>
                        – free lessons in maths and science
                    </li>

                    <li>
                        <a href="https://openstax.org/" target="_blank" rel="noopener">
                            OpenStax
                        </a>
                        – free, peer-reviewed textbooks
                    </li>

                    <li>
                        <a href="https://www.bbc.co.uk/bitesize" target="_blank" rel="noopener">
                            BBC Bitesize
                        </a>
                        – revision guides by subject
                    </li>

                </ul>

            </section>


            <section id="media" class="section">

                <header class="section-head">

                    <h2>Media Lessons</h2>

                    <p>Watch and listen to bite-sized lessons wherever you are.</p>

                </header>

                <div class="media-grid">

                    <article class="media-card video-card">

                        <figure>

                            <video controls preload="metadata" poster="images/video-poster.svg">

                                <source src="images/song.mp4" type="video/mp4">

                                Your browser does not support the video element.

                            </video>

                            <figcaption>
                                Video lesson: <em>How to Study Smarter</em> (sample clip)
                            </figcaption>

                        </figure>

                        <h3>Lesson 1: Study Smarter</h3>

                        <p>
                            An introduction to active recall, spaced repetition
                            and how to plan a revision week.
                        </p>

                    </article>


                    <article class="media-card audio-card">

                        <figure>

                            <img
                                src="images/mentor.webp"
                                alt="Avatar of a StudyNest mentor wearing a teal top"
                                class="avatar"
                            >

                            <figcaption>StudyNest Podcast – Episode 4</figcaption>

                        </figure>

                        <h3>Focus Session Audio</h3>

                        <p>
                            A calm background tone to help you concentrate
                            during a 25-minute Pomodoro session.
                        </p>

                        <audio controls preload="metadata">

                            <source src="images/National.m4a" type="audio/mp4">

                            Your browser does not support the audio element.

                        </audio>

                    </article>

                </div>

            </section>


            <section id="tips" class="section">

                <header class="section-head">

                    <h2>Study Tips</h2>

                    <p>Simple habits that make a big difference.</p>

                </header>

                <div class="tips">

                    <article class="tip">

                        <span class="tip-num">01</span>

                        <h3>Plan your week</h3>

                        <p>
                            Block short study sessions in a planner
                            and set one clear goal for each one.
                        </p>

                    </article>


                    <article class="tip">

                        <span class="tip-num">02</span>

                        <h3>Test yourself</h3>

                        <p>
                            Close your notes and recall what you learned.
                            Testing beats re-reading.
                        </p>

                    </article>


                    <article class="tip">

                        <span class="tip-num">03</span>

                        <h3>Take breaks</h3>

                        <p>
                            Work for 25 minutes, then rest for 5.
                            Your brain needs time to store information.
                        </p>

                    </article>

                </div>


                <h3 class="sub-heading">Exam-day checklist</h3>

                <ol class="checklist">

                    <li>Get a good night's sleep</li>

                    <li>Eat breakfast and drink water</li>

                    <li>Pack pens, calculator and student ID</li>

                    <li>Arrive 15 minutes early</li>

                </ol>

            </section>

        </main>


        <aside class="sidebar">


            <!-- ANNOUNCEMENTS -->
            <section class="widget">

                <h2>📢 Announcements</h2>

                <ul class="announcements">

                    <li>
                        <time datetime="2026-12-10">10 Dec</time>
                        New Chemistry module launches
                    </li>

                    <li>
                        <time datetime="2026-12-15">15 Dec</time>
                        Live Q&amp;A on exam revision
                    </li>

                    <li>
                        <time datetime="2026-12-20">20 Dec</time>
                        Library closes for holidays
                    </li>

                </ul>

            </section>

            <section class="widget">

                <h2>📅 Upcoming Deadlines</h2>

                <ul class="deadlines">

                    <li>
                        <span>Web Design Project</span>
                        <strong>Dec 12</strong>
                    </li>

                    <li>
                        <span>Algebra Quiz</span>
                        <strong>Dec 14</strong>
                    </li>

                    <li>
                        <span>Physics Lab Report</span>
                        <strong>Dec 18</strong>
                    </li>

                </ul>

            </section>

            <section class="widget widget-highlight">

                <h2>Quote of the Week</h2>

                <blockquote>
                    “The beautiful thing about learning is that no one
                    can take it away from you.”
                </blockquote>

                <p class="quote-author">— B.B. King</p>

            </section>


            <!-- POPULAR TOPICS -->
            <section class="widget">

                <h2>Popular Topics</h2>

                <ul class="topic-tags">

                    <li><a href="#">HTML</a></li>

                    <li><a href="#">CSS Grid</a></li>

                    <li><a href="#">Calculus</a></li>

                    <li><a href="#">Essays</a></li>

                    <li><a href="#">Atoms</a></li>

                    <li><a href="#">Revision</a></li>

                </ul>

            </section>

        </aside>

    </div>


    <footer id="contact" class="site-footer">

        <div class="footer-grid">


            <!-- ABOUT -->
            <section class="footer-about">

                <a href="#home" class="brand brand-light">

                    <span class="brand-mark">SN</span>

                    <span class="brand-text">Study<strong>Nest</strong></span>

                </a>

                <p>
                    A free learning resource platform built by students,
                    for students.
                </p>

            </section>


            <section>

                <h2>Explore</h2>

                <ul>

                    <li><a href="#courses">Courses</a></li>

                    <li><a href="#resources">Resources</a></li>

                    <li><a href="#media">Media Lessons</a></li>

                    <li><a href="#tips">Study Tips</a></li>

                </ul>

            </section>


            <!-- HELP -->
            <section>

                <h2>Help</h2>

                <ul>

                    <li><a href="#">FAQ</a></li>

                    <li><a href="#">Accessibility</a></li>

                    <li><a href="#">Privacy Policy</a></li>

                </ul>



            <!-- CONTACT -->
            <section>

                <h2>Contact</h2>

                <address>

                    <a href="mailto:np03cs4a230256@heraldcollege.edu.np">
                        np03cs4a230256@heraldcollege.edu.np
                    </a>

                    <br>

                    Student Centre, Room 204

                    <br>

                    Mon–Fri, 9am–5pm

                </address>

            </section>

        </div>

        <p class="copyright">
            &copy; 2026 StudyNest. All rights reserved.
        </p>

    </footer>

</body>

</html>
