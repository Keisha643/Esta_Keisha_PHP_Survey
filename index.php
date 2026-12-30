<?php

declare(strict_types=1);

session_start();

// It retrieves validation errors and previous answers.
$errors = $_SESSION['form_errors'] ?? [];

// It resets errors on refresh.
$_SESSION['form_errors'] = [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pet Adoption</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/grid.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
</head>


<body>
    <header>
        <h1>Want to Adopt a Companion?</h1>
    </header>


    <main class="grid-con">
        <section class="survey-section col-span-full m-col-start-2 m-col-end-12 l-col-start-2 l-col-end-12 xl-col-start-2 xl-col-end-12" aria-labelledby="survey-heading">
            <h2 id="survey-heading">Meet These Adorable Creatures!</h2>
            <p class="survey-introduction">Before that, tell us a little about yourself and the type of pet you're hoping to adopt.</p>
            <form action="includes/scripts/process_adoption_form.php" method="POST" novalidate>


                <!-- SECTION 1: SHORT-TEXT QUESTIONS -->
                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('firstName', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['firstName'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="firstName">What is your First Name?</label>
                    <input id="firstName" name="firstName" type="text" maxlength="50" required>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('lastName', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['lastName'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="lastName">What is your Last Name?</label>
                    <input id="lastName" name="lastName" type="text" maxlength="50" required>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('email', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="email">What is your Email Address?</label>
                    <input id="email" name="email" type="email" maxlength="100" required>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('country', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['country'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="country">What Country do you currently live in?</label>
                    <input id="country" name="country" type="text" maxlength="100" required>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('city', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['city'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="city">In which City do you currently live in?</label>
                    <input id="city" name="city" type="text" maxlength="100" required>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <?php 
                        if (array_key_exists('occupation', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['occupation'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    ?>
                    <label for="occupation">What is your Occupation/Job?</label>
                    <input id="occupation" name="occupation" type="text" maxlength="100" required>
                </div>


                <!-- SECTION 2: MULTIPLE CHOICE QUESTIONS -->
                <section class="multiple-choice col-span-full m-col-span-12 l-col-span-12">
                    <div class="sect2-heading">
                        <h2>Pet Preferences</h2>
                        <p>Tell us more about the companion you're looking for.</p>
                    </div>

                    <div class="checkboxes col-span-full m-col-span-12 l-col-span-12">
                        <fieldset class="section2">
                            <legend>1. What type of animal do you prefer as a companion?</legend>
                                <?php if (isset($errors['pets'])): ?>
                                    <p class="error">
                                        <?php echo htmlspecialchars($errors['pets'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                <?php endif; ?>
                            <div class="checkboxes-options">
                                <input type="checkbox" id="pet1" name="pets[]" value="Hamster">
                                <label for="pet1">Hamster</label>

                                <input type="checkbox" id="pet2" name="pets[]" value="Fish">
                                <label for="pet2">Fish</label>

                                <input type="checkbox" id="pet3" name="pets[]" value="Bird">
                                <label for="pet3">Bird</label>

                                <input type="checkbox" id="pet4" name="pets[]" value="Dog">
                                <label for="pet4">Dog</label>

                                <input type="checkbox" id="pet5" name="pets[]" value="Cat">
                                <label for="pet5">Cat</label>

                                <input type="checkbox" id="pet6" name="pets[]" value="Turtle">
                                <label for="pet6">Turtle</label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="checkboxes col-span-full m-col-span-12 l-col-span-12">
                        <fieldset class="section2">
                            <legend>2. What qualities are you looking for in a pet?</legend>
                                <?php if (isset($errors['qualities'])): ?>
                                    <p class="error">
                                        <?php echo htmlspecialchars($errors['qualities'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                <?php endif; ?>

                            <div class="checkboxes-options">
                                <input type="checkbox" id="pet_quality1" name="qualities[]" value="Playful">
                                <label for="pet_quality1">Playful</label>

                                <input type="checkbox" id="pet_quality2" name="qualities[]" value="Calm">
                                <label for="pet_quality2">Calm</label>

                                <input type="checkbox" id="pet_quality3" name="qualities[]" value="Affectionate">
                                <label for="pet_quality3">Affectionate</label>

                                <input type="checkbox" id="pet_quality4" name="qualities[]" value="Independent">
                                <label for="pet_quality4">Independent</label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="checkboxes col-span-full m-col-span-12 l-col-span-12">
                        <fieldset class="section2">
                            <legend>3. How many companions are you looking to adopt?</legend>
                                <?php if (isset($errors['companions'])): ?>
                                    <p class="error">
                                        <?php echo htmlspecialchars($errors['companions'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="checkboxes-options">
                                    <input type="checkbox" id="pet_adopt1" name="companions[]" value="One">
                                    <label for="pet_adopt1">One</label>

                                    <input type="checkbox" id="pet_adopt2" name="companions[]" value="Two">
                                    <label for="pet_adopt2">Two</label>

                                    <input type="checkbox" id="pet_adopt3" name="companions[]" value="Three">
                                    <label for="pet_adopt3">Three</label>
                                </div>
                        </fieldset>
                    </div>
                </section>


                <!-- SECTION 3: LONG FORMAT QUESTIONS -->
                <section class="long-format col-span-full m-col-span-12 l-col-span-12">
                    <div class="sect3-heading">
                        <h2>Adoption Experience</h2>
                        <p>Tell us about your reasons for adopting and your experience caring for animals.</p>
                    </div>

                    <div class="long-questions col-span-full m-col-span-12 l-col-span-12">
                            <label for="why_adopt">Why would you like to adopt?</label>

                        <textarea id="why_adopt" name="why_adopt" required></textarea>
                        <?php
                            if (array_key_exists('why_adopt', $errors)) {
                                echo '<p class="error">' .
                                    htmlspecialchars($errors['why_adopt'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="long-questions col-span-full m-col-span-12 l-col-span-12">
                            <label for="prev_exp">What was your experience with your previous pet or animal that made you want to get a pet?</label>

                        <textarea id="prev_exp" name="prev_exp" required></textarea>
                        <?php
                            if (array_key_exists('prev_exp', $errors)) {
                                echo '<p class="error">' .
                                    htmlspecialchars($errors['prev_exp'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>
                </section>


                <!-- SECTION 4: SINGLE-SELECT QUESTIONS -->
                <section class="single-select col-span-full m-col-span-12 l-col-span-12">
                    <div class="sect4-heading">
                        <h2>Adoption Readiness</h2>
                        <p>These questions help us understand your lifestyle and preparedness for adopting a pet companion.</p>
                    </div>
                        
                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_time">1. How much time can you spend with your pet daily?</label>
                        <select id="pet_time" name="pet_time" required>
                            <option></option>
                            <option>2-4 hours daily</option>
                            <option>3-6 hours daily</option>
                            <option>4-8 hours daily</option>
                            <option>10-14 hours daily</option>
                            <option>Other</option>
                        </select>

                        <?php
                            if (array_key_exists('pet_time', $errors)) {
                                echo '<p class="error">' . htmlspecialchars($errors['pet_time'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_size">2. What size of pet would you prefer?</label>
                        <select id="pet_size" name="pet_size" required>
                            <option></option>
                            <option>Small</option>
                            <option>Medium</option>
                            <option>Large</option>
                        </select>

                        <?php
                            if (array_key_exists('pet_size', $errors)) {
                                echo '<p class="error">' . htmlspecialchars($errors['pet_size'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_finance">3. Are you financially prepared for veterinary expenses?</label>
                        <select id="pet_finance" name="pet_finance" required>
                            <option></option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>

                        <?php
                            if (array_key_exists('pet_finance', $errors)) {
                                echo '<p class="error">' . htmlspecialchars($errors['pet_finance'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_apt">4. Do you live in an apartment/suite/building that allows pets?</label>
                        <select id="pet_apt" name="pet_apt" required>
                            <option></option>
                            <option>Yes, I live in an apartment/suite/building that allows pets.</option>
                            <option>No, I live in an apartment/suite/building that does not allow pets.</option>
                        </select>

                        <?php
                            if (array_key_exists('pet_apt', $errors)) {
                                echo '<p class="error">' . htmlspecialchars($errors['pet_apt'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>
                </section>


                <!-- SECTION 5: ATYPICAL FIELDS -->
                <section class="atypical-fields col-span-full m-col-span-12 l-col-span-12">
                    <div class="sect5-heading">
                        <h2>Additional Information</h2>
                        <p>Lastly, these last few questions will help us analyze the results of the survey.</p>
                    </div>

                    <div class="form-group col-span-full m-col-span-6 l-col-span-6">
                        <label for="meeting_date">1. When are you available to set a meeting with your future pet companion?</label>
                        <input type="date" id="meeting_date" name="meeting_date" required>

                        <?php
                            if (array_key_exists('meeting_date', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['meeting_date'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="form-group col-span-full m-col-span-6 l-col-span-6">
                        <label for="phone">2. What is your telephone number?</label>
                        <input type="tel" id="phone" name="phone" placeholder="8888888888" required>

                        <?php
                            if (array_key_exists('phone', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['phone'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>

                    <div class="form-group col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_color">3. Do you have a preferred colour for fur, coat, feather, etc.?</label>
                        <input type="color" id="pet_color" name="pet_color" value="#333333" required>

                        <?php
                            if (array_key_exists('pet_color', $errors)) {
                            echo '<p class="error">' . htmlspecialchars($errors['pet_color'], ENT_QUOTES, 'UTF-8') .
                                    '</p>';
                            }
                        ?>
                    </div>
                </section>

                <button class="col-span-full m-col-span-12 l-col-span-12" type="submit">Submit Adoption Application</button>
            </form>
        </section>
    </main>
    </body>
</html>