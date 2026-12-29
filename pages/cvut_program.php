<?php
require_once __DIR__ . '/../php/auth.php';

// Errors and entered values from a failed application (empty if none)
$apply  = take_form_state("apply");
$errors = $apply["errors"];
$old    = $apply["old"];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@100;200;300;400;600;800&family=Tilt+Neon&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../css/styles.css">
        <link rel="stylesheet" href="../css/courses.css">
        <title>CVUT program</title>
    </head>
    <body class="programs">
        <?php require __DIR__ . '/../includes/header.php'; ?>
        <img src="../images/courses/technical_background.jpg" alt="Prague" class="img_prague_courses cvut_program">
        <main class="container_program cvut_program">
            <div class="left_container_program">
                <div class="left_container_program_section_1">
                    <h1 class="h1_program cvut">Admission to CTU and technical specialties</h1>
                    <h3 class="h3_program cvut">This one-year course will prepare you to study architecture, engineering, civil aviation, nuclear or chemical engineering, biomedicine, information technology and programming, and other fields.</h3>
                    <p class="p_program cvut">The course will prepare you for admission to technical universities such as:</p>
                    <div class="university_links cvut">
                        <a href="" class="a_university_link">České vysoké účení v Praze</a>
                        <a href="" class="a_university_link">Česká zemědelská univerzita
                        </a>
                        <a href="" class="a_university_link">Vysoké učení technické v Brně</a>
                        <a href="" class="a_university_link">Technická univerzita v Liberci</a>
                        <a href="" class="a_university_link">Západočeská univerzita v Plzni</a>
                        <a href="" class="a_university_link">Vysoká škola chemicko-technologická v Praze</a>
                        <a href="" class="a_university_link">Univerzita Tomáše Bati ve Zlíně</a>
                    </div>
                    <p class="p_program cvut">As we have already written, high school in the Czech Republic is completely free, even for foreigners. The main requirements are a certificate confirming knowledge of the Czech language at level B1 or B2 and successful passing of entrance exams.</p>
                </div>
                <div class="title_line_university_program">
                    <div class="main_container_section_3_title section_title">
                        <h1 class="h1_program">Czech Technical University in Prague</h1>
                    </div>
                    <hr class="hr_title hr_title_program">
                    <p class="p_program title">Basic information</p>
                </div>
                <p class="p_program cvut">The oldest technical university in Central Europe and the oldest civilian technical university in the world. The university works closely with international companies, including Toyota, Skanska, Bosch, Siemens, Honeywell, GE, Rockwell, ABB Group, McKinsey, DaimlerChrysler, Skoda Auto, Ericsson and Vodafone - all students undergo internships there and are most often placed in these companies. .

                CTU is a huge and technological university: about 25 thousand students study here (and many foreigners). The prestige of the university is confirmed by high places in international rankings, for example, according to Quacquarelli Symonds (QS), CTU is among the best universities on the planet for 2021 and, after Charles and the University of Chemical Technology, ranks third in the Czech Republic.</p>
                <div class="title_line_university_program">
                    <div class="main_container_section_3_title section_title">
                        <h1 class="h1_program">Our program includes:</h1>
                    </div>
                    <hr class="hr_title hr_title_program includes">
                </div>
                <div class="includes_program_container">
                    <div class="includes_box">
                        <div class="head_includes_box">
                            <h3 class="h3_includes_box">Preparation and documentation</h3>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">Aaccommodation and health insurance</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">Preparing for an interview at the consulate</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Full package of visa documents</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Advices</p>
                        </div>                       
                    </div>
                    <div class="includes_box">
                        <div class="head_includes_box">
                            <h3 class="h3_includes_box">Maintenance and support</h3>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">Meeting at the airport and transfere</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">Accommodation, introduction to Prague</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Registration in the police</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Preparation of documents for nostrification</p>
                        </div>   
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Profiling (presentation of universities and specialties)</p>
                        </div> 
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Monitoring attendance and progress</p>
                        </div>                     
                    </div>
                    <div class="includes_box">
                        <div class="head_includes_box">
                            <h3 class="h3_includes_box">Study</h3>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">640 hours of Czech language with different teachers</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box">145 hours of mathematics</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">145 hours of specialized subject</p>
                        </div>
                        <div class="p_img_box">
                            <img src="../images/courses/free-icon-verify-8358886.png" alt="Check mark" class="img_includes_box">
                            <p class="p_includes_box box">Terminology</p>
                        </div>                       
                    </div>
                </div>
            </div>
            <div class="course_box cvut_right_sticky_box">
                <div class="div_image_course_box sticky_cvut">
                    <h1 class="h1_course_box h1_sticky_cvut">Admission to CTU and technical specialties</h1>
                </div>
                <div class="columns_text_course_box">
                    <div class="first_column_text">
                        <p class="p_text_course_box">Start date</p>
                        <h3 class="h3_text_course_box">Oct. 1st 2024</h3>
                        <p class="p_text_course_box">Place</p>
                        <h3 class="h3_text_course_box">Prague</h3>
                        <p class="p_text_course_box">Price</p>
                        <h3 class="h3_text_course_box h3_price">5400</h3>
                    </div>
                    <div class="second_column_text">
                        <p class="p_text_course_box">Duration</p>
                        <h3 class="h3_text_course_box">12 months</h3>
                        <p class="p_text_course_box">Number of hours</p>
                        <h3 class="h3_text_course_box">930</h3>
                    </div>
                </div>         
                <button type="button" class="button_course_box" id="submitButton">Apply</button>
            </div>
        </main>

        <!-- Modal window: apply for a program (opened by the "Apply" button) -->
        <div class="modal<?php echo !empty($errors) ? " is_open" : ""; ?>" id="modal_window">
            <div class="modal_panel modal_panel_program" role="dialog" aria-modal="true" aria-labelledby="apply_title">
                <button type="button" class="modal_close" id="close" aria-label="Close">&times;</button>
                <h2 class="modal_title" id="apply_title">Apply for a program</h2>
                <p class="modal_lead">Fill in your details and choose the program. All fields are required.</p>
                <form action="../php/register_program_form.php" id="form-course" class="modal_form" method="post" novalidate>
                    <?php echo csrf_field(); ?>
                    <p class="field_error form_error"><?php echo htmlspecialchars($errors["form"] ?? ""); ?></p>
                    <div class="field_row">
                        <div class="field">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" autocomplete="given-name" required
                                   value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>"
                                   class="<?php echo isset($errors["name"]) ? "invalid" : ""; ?>">
                            <p class="field_error"><?php echo htmlspecialchars($errors["name"] ?? ""); ?></p>
                        </div>
                        <div class="field">
                            <label for="surname">Surname</label>
                            <input type="text" name="surname" id="surname" autocomplete="family-name" required
                                   value="<?php echo htmlspecialchars($old["surname"] ?? ""); ?>"
                                   class="<?php echo isset($errors["surname"]) ? "invalid" : ""; ?>">
                            <p class="field_error"><?php echo htmlspecialchars($errors["surname"] ?? ""); ?></p>
                        </div>
                    </div>
                    <div class="field_row">
                        <div class="field">
                            <label for="date">Date of birth</label>
                            <input type="date" name="date" id="date" autocomplete="bday" required
                                   value="<?php echo htmlspecialchars($old["date"] ?? ""); ?>"
                                   class="<?php echo isset($errors["date"]) ? "invalid" : ""; ?>">
                            <p class="field_error"><?php echo htmlspecialchars($errors["date"] ?? ""); ?></p>
                        </div>
                        <div class="field">
                            <label for="phone">Phone number</label>
                            <input type="tel" name="phone" id="phone" autocomplete="tel" placeholder="+420 123 456 789" required
                                   value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>"
                                   class="<?php echo isset($errors["phone"]) ? "invalid" : ""; ?>">
                            <p class="field_error"><?php echo htmlspecialchars($errors["phone"] ?? ""); ?></p>
                        </div>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" autocomplete="email" required
                               value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>"
                               class="<?php echo isset($errors["email"]) ? "invalid" : ""; ?>">
                        <p class="field_error"><?php echo htmlspecialchars($errors["email"] ?? ""); ?></p>
                    </div>
                    <div class="field">
                        <label for="program">Program</label>
                        <select name="programs" id="program" class="<?php echo isset($errors["programs"]) ? "invalid" : ""; ?>">
                            <?php
                            $program_options = [
                                "technical program"    => "Technical program",
                                "economical program"   => "Economics program",
                                "humanitarian program" => "Humanitarian program",
                                "medical program"      => "Medical program",
                                "art program"          => "Art program"
                            ];
                            foreach ($program_options as $value => $label): ?>
                                <option value="<?php echo htmlspecialchars($value); ?>"<?php echo ($old["programs"] ?? "") === $value ? " selected" : ""; ?>><?php echo htmlspecialchars($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="field_error"><?php echo htmlspecialchars($errors["programs"] ?? ""); ?></p>
                    </div>
                    <input type="submit" id="sumbitButtonForm" class="modal_submit" value="Send application">
                </form>
            </div>
        </div>

        <?php require __DIR__ . '/../includes/footer.php'; ?>
        <script src="../js/course_modal.js"></script>
    </body>
</html>