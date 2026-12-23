<?php

session_start();

if (array_key_exists('errors', $_SESSION)) {
    $errors = $_SESSION['errors'];
} else {
    $errors = [];
};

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

// This preserves selected checkboxes.
function isChecked($field, $value)
{
    global $old;

    $selected = $old[$field] ?? [];

    return is_array($selected) && in_array($value, $selected, true)
        ? 'checked'
        : '';
}

// This preserves selected radio buttons.
function isSelected($field, $value)
{
    global $old;

    return ($old[$field] ?? '') === $value
        ? 'checked'
        : '';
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


// $firstName = trim($_POST['firstName'] ?? '');

// if ($firstName === '') {
//     $errors['firstName'] = 'First name is required.';
// } elseif (strlen($firstName) < 2) {
//     $errors['firstName'] = 'First name must contain at least 5 characters.';
// }


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pet Adoption</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="main.css">
</head>


<body>
    <header>
        <h1>Want to Adopt a Companion?</h1>
    </header>


    <main>
        <section class="survey-section" aria-labelledby="survey-heading">
            <h2>Meet These Adorable Creatures!</h2>
            <p class="survey-introduction">Before that, tell us a little about yourself and the type of pet you're hoping to adopt.</p>
            <form action="includes/process_adoption_form.php" method="POST">
                <?php if (count($errors) > 0): ?>
                    <?php foreach ($errors as $error): ?>
                        <span style="color: red"><?php echo $error; ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>


                <!-- SECTION 1: SHORT-TEXT QUESTIONS -->
                <div class="form-group">
                    <label for="firstName">What is your First Name?</label>
                    <input id="firstName" name="firstName" type="text" minlength="10" maxlength="20" value="<?php echo oldValue('firstName'); ?>" required <?php errorAttributes('firstName'); ?>>

                    <?php showError('firstName'); ?>
                </div>

                <div>
                    <label for="lastName">What is your Last Name?</label>
                    <input id="lastName" name="lastName" type="text" required minlength="10" maxlength="20" value="<?php echo oldValue('lastName'); ?>" required <?php errorAttributes('lastName'); ?>>

                    <?php showError('lastName'); ?>
                </div>

                <div>
                    <label for="email">What is your Email Address?</label>
                    <input id="email" name="email" type="email" minlength="50" maxlength="100" value="<?php echo oldValue('email'); ?>" required <?php errorAttributes('email'); ?>>

                    <?php showError('email'); ?>
                </div>

                <div>
                    <label for="country">What Country do you currently live in?</label>
                    <input id="country" name="country" type="text" minlength="50" maxlength="100" value="<?php echo oldValue('country'); ?>" required <?php errorAttributes('country'); ?>>

                    <?php showError('country'); ?>
                </div>

                <div>
                    <label for="city">In which City do you live in?</label>
                    <input id="city" name="city" type="text" minlength="50" maxlength="100" value="<?php echo oldValue('city'); ?>" required <?php errorAttributes('city'); ?>>

                    <?php showError('city'); ?>
                </div>

                <div>
                    <label for="occupation">What is your Occupation?</label>
                    <input id="occupation" name="occupation" type="text" minlength="50" maxlength="100" value="<?php echo oldValue('occupation'); ?>" <?php errorAttributes('occupation'); ?>>

                    <?php showError('occupation'); ?>
                </div>


                <!-- SECTION 2: MULTIPLE CHOICE QUESTIONS -->
                <section class="multiple-choice">
                    <div class="sect2-heading">
                        <h2>Pet Preferences</h2>
                        <p>Tell us more about the companion you're looking for.</p>
                    </div>

                    <div class="checkboxes">
                        <fieldset class="section2">
                            <h4>1. What type of animal do you prefer as a companion?</h4>

                            <?php $petTypes = [
                                'Hamster',
                                'Fish',
                                'Bird',
                                'Dog',
                                'Cat',
                                'Turtle',
                                'Other'
                            ];
                            ?>

                            <?php foreach ($petTypes as $index => $pet): ?>

                                <div class="checkbox-options">
                                    <input type="checkbox" id="petType<?php echo $index; ?>" name="petTypes[]" value="<?php echo escape($pet); ?>" <?php echo isChecked('petTypes', $pet); ?>
                                        <label for="petType<?php echo $index; ?>">
                                    <?php echo escape($pet); ?>
                                    </label>
                                </div>

                            <?php endforeach; ?>
                            <?php showError('petTypes'); ?>
                        </fieldset>
                    </div>

                    <div class="checkboxes">
                        <fieldset class="section2">
                            <h4>2. What qualities are you looking for in a pet?</h4>

                            <?php $petQualities = [
                                'Playful',
                                'Calm',
                                'Affectionate',
                                'Independent'
                            ];
                            ?>

                            <?php foreach ($petQualities as $index => $pet): ?>
                                <div class="checkbox-options">
                                    <input type="checkbox" id="petQuality<?php echo $index; ?>" name="petQualities[]" value="<?php echo escape($pet); ?>" <?php echo isChecked('petQualities', $pet); ?>
                                        <label for="petQuality<?php echo $index; ?>">
                                    <?php echo escape($pet); ?>
                                    </label>
                                </div>

                            <?php endforeach; ?>
                            <?php showError('petQualities'); ?>
                        </fieldset>
                    </div>

                    <div class="checkboxes">
                        <fieldset>
                            <h4>3. How many companions are you looking to adopt?</h4>

                            <?php $petAdopt = [
                                'One',
                                'Two',
                                'Three'
                            ];
                            ?>

                            <?php foreach ($petAdopt as $index => $pet): ?>

                                <div class="checkbox-options">
                                    <input type="checkbox" id="petAdopt<?php echo $index; ?>" name="petAdopt[]" value="<?php echo escape($pet); ?>" <?php echo isChecked('petAdopt', $pet); ?>
                                        <label for="petAdopt<?php echo $index; ?>">
                                    <?php echo escape($pet); ?>
                                    </label>
                                </div>

                            <?php endforeach; ?>
                            <?php showError('petAdopt'); ?>

                        </fieldset>
                    </div>
                </section>


                <!-- SECTION 3: LONG FORMAT QUESTIONS -->
                <section>
                    <div>
                        <h3>Why would you like to adopt?</h3>
                    </div>

                    <div>
                        <h3>Have you ever had a pet companion before? If yes, describe your experience with your previous pet companion.</h3>
                        <ul>
                            <li>No</li>
                            <li>Yes</li>
                        </ul>
                    </div>
                </section>


                <!-- SECTION 4: SINGLE-SELECT QUESTIONS -->
                <section>
                    <div>
                        <h4>1. How much time can you spend with your pet daily?</h4>
                        <ul>
                            <li>2-4 hours daily</li>
                            <li>3-6 hours daily</li>
                            <li>4-8 hours daily</li>
                            <li>Other</li>
                        </ul>
                    </div>

                    <div>
                        <h4>2. What size of pet would you prefer?</h4>
                        <ul>
                            <li>Small</li>
                            <li>Medium</li>
                            <li>Large</li>
                        </ul>
                    </div>

                    <div>
                        <h4>3. Are you financially prepared for veterinary expenses?</h4>
                        <ul>
                            <li>Yes</li>
                            <li>No</li>
                        </ul>
                    </div>

                    <div>
                        <h4>4. Do you live in a apartment/suite/building that allows pets?</h4>
                        <ul>
                            <li>Yes, I live in an apartment/suite/building that allows pets.</li>
                            <li>No, I live in an apartment/suite/building that does not allow pets.</li>
                            <li>Other</li>
                        </ul>
                    </div>
                </section>


                <!-- SECTION 5: ATYPICAL FIELDS -->
                <section>
                    <div>
                        <h2>Lastly, these last few questions will help us analyze the results of the survey.</h2>
                    </div>

                    <div>
                        <h3>When are you available to set a meeting with your future pet companion?</h3>
                    </div>

                    <div>
                        <h3>What is your telephone number?</h3>
                    </div>

                    <div>
                        <h3>Do you have a preferred colour for fur, coat, feather, etc.?</h3>
                    </div>
                </section>

                <button type="submit">Send</button>
            </form>
        </section>
    </main>


    <script src="main.js>
    </body>
</html>