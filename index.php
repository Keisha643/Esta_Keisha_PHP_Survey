<?php

session_start();

// It retrieves validation errors and previous answers.
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// It will retrieve submission messages.
$success = $_SESSION['success'] ?? false;
$formMessage = $_SESSION['formMessage'] ?? '';

// This clears session messages after retrieving them.
unset(
    $_SESSION['errors'],
    $_SESSION['old'],
    $_SESSION['success'],
    $_SESSION['formMessage']
);

// It helps escape submitted values before displaying them.
function escape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// This retrieves previous answers.
function oldValue($field)
{
    global $old;

    $value = $old[$field] ?? '';

    return escape(is_string($value) ? $value : '');
}

// It displays errors beneath individual questions.
function showError($field)
{
    global $errors;

    if (isset($errors[$field])) {
        echo '<p class="error-message" id="' . escape($field) . '-error">';
        echo escape($errors[$field]);
        echo '</p>';
    }
}

// It adds accessibility attributes to invalid fields.
function errorAttributes($field)
{
    global $errors;

    if (isset($errors[$field])) {
        echo 'aria-invalid="true" aria-describedby="' . escape($field) . '-error"';
    }
}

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
            <form action="includes/scripts/process_adoption_form.php" method="POST">
                <?php if (!empty($errors)): ?>
                    <div class="form-message" role="alert">
                        <p>Please correct the highlighted fields before submitting.</p>
                    </div>
                <?php endif; ?>


                <!-- SECTION 1: SHORT-TEXT QUESTIONS -->
                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="firstName">What is your First Name?</label>
                    <input id="firstName" name="firstName" type="text" minlength="3" maxlength="15" value="<?php echo oldValue('firstName'); ?>" required <?php errorAttributes('firstName'); ?>>

                    <?php showError('firstName'); ?>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="lastName">What is your Last Name?</label>
                    <input id="lastName" name="lastName" type="text" minlength="3" maxlength="15" value="<?php echo oldValue('lastName'); ?>" required <?php errorAttributes('lastName'); ?>>

                    <?php showError('lastName'); ?>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="email">What is your Email Address?</label>
                    <input id="email" name="email" type="email" minlength="5" maxlength="100" value="<?php echo oldValue('email'); ?>" required <?php errorAttributes('email'); ?>>

                    <?php showError('email'); ?>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="country">What Country do you currently live in?</label>
                    <input id="country" name="country" type="text" minlength="2" maxlength="100" value="<?php echo oldValue('country'); ?>" required <?php errorAttributes('country'); ?>>

                    <?php showError('country'); ?>
                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="city">In which City do you live in?</label>
                    <input id="city" name="city" type="text" minlength="2" maxlength="100" value="<?php echo oldValue('city'); ?>" required <?php errorAttributes('city'); ?>>

                </div>

                <div class="short-text col-span-full m-col-span-6 l-col-span-6 xl-col-span-6">
                    <label for="occupation">What is your Occupation?</label>
                    <input id="occupation" name="occupation" type="text" minlength="2" maxlength="100" value="<?php echo oldValue('occupation'); ?>" required <?php errorAttributes('occupation'); ?>>

                    <?php showError('occupation'); ?>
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

                            <div class="checkboxes-options">
                                <input type="checkbox" id="pet1" name="pet1" value="1">
                                <label for="pet1">Hamster</label>

                                <input type="checkbox" id="pet2" name="pet2" value="2">
                                <label for="pet2">Fish</label>

                                <input type="checkbox" id="pet3" name="pet3" value="3">
                                <label for="pet3">Bird</label>

                                <input type="checkbox" id="pet4" name="pet4" value="4">
                                <label for="pet4">Dog</label>

                                <input type="checkbox" id="pet5" name="pet5" value="5">
                                <label for="pet5">Cat</label>

                                <input type="checkbox" id="pet6" name="pet6" value="6">
                                <label for="pet6">Turtle</label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="checkboxes col-span-full m-col-span-12 l-col-span-12">
                        <fieldset class="section2">
                            <legend>2. What qualities are you looking for in a pet?</legend>
                            <div class="checkboxes-options">
                                <input type="checkbox" id="pet_quality1" name="pet_quality1" value="1">
                                <label for="pet_quality1">Playful</label>

                                <input type="checkbox" id="pet_quality2" name="pet_quality2" value="2">
                                <label for="pet_quality2">Calm</label>

                                <input type="checkbox" id="pet_quality3" name="pet_quality3" value="3">
                                <label for="pet_quality3">Affectionate</label>

                                <input type="checkbox" id="pet_quality4" name="pet_quality4" value="4">
                                <label for="pet_quality4">Independent</label>
                            </div>
                        </fieldset>
                    </div>

                    <div class="checkboxes col-span-full m-col-span-12 l-col-span-12">
                        <fieldset class="section2">
                            <legend>3. How many companions are you looking to adopt?</legend>
                                <div class="checkboxes-options">
                                    <input type="checkbox" id="pet_adopt1" name="pet_adopt1" value="1">
                                    <label for="pet_adopt1">One</label>

                                    <input type="checkbox" id="pet_adopt2" name="pet_adopt2" value="2">
                                    <label for="pet_adopt2">Two</label>

                                    <input type="checkbox" id="pet_adopt3" name="pet_adopt3" value="3">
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
                    </div>

                    <div class="long-questions col-span-full m-col-span-12 l-col-span-12">
                            <label for="prev_exp">What was your experience with your previous pet or animal that made you want to get a pet?</label>

                        <textarea id="prev_exp" name="prev_exp" required></textarea>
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
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_size">2. What size of pet would you prefer?</label>
                        <select id="pet_size" name="pet_size" required>
                            <option></option>
                            <option>Small</option>
                            <option>Medium</option>
                            <option>Large</option>
                        </select>
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_finance">3. Are you financially prepared for veterinary expenses?</label>
                        <select id="pet_finance" name="pet_finance" required>
                            <option></option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <div class="multi-answer col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_apt">4. Do you live in a apartment/suite/building that allows pets?</label>
                        <select id="pet_apt" name="pet_apt" required>
                            <option></option>
                            <option>Yes, I live in an apartment/suite/building that allows pets.</option>
                            <option>No, I live in an apartment/suite/building that does not allow pets.</option>
                        </select>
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
                    </div>

                    <div class="form-group col-span-full m-col-span-6 l-col-span-6">
                        <label for="phone">2. What is your telephone number?</label>
                        <input type="tel" id="phone" name="phone" placeholder="888-888-8888" required>
                    </div>

                    <div class="form-group col-span-full m-col-span-6 l-col-span-6">
                        <label for="pet_color">3. Do you have a preferred colour for fur, coat, feather, etc.?</label>
                        <input type="color" id="pet_color" name="pet_color" value="#333333" required>
                    </div>
                </section>

                <button class="col-span-full m-col-span-12 l-col-span-12" type="submit">Submit Adoption Application</button>
            </form>
        </section>
    </main>
    </body>
</html>