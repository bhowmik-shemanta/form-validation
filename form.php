<?php
    
    // $saved_date = get_option('fv_form_submission_date');

    // if ( !empty($saved_date) ) {

    //     echo "<div class='fv-form-submission-data'>";
    //     echo 'Name: ' . esc_html($saved_date['user_name']) . '<br>';
    //     echo 'Email: ' . esc_html($saved_date['user_email']) . '<br>';
    //     echo 'Age: ' . esc_html($saved_date['user_age']) . '<br>';
    //     echo 'Message: ' . esc_html($saved_date['user_message']) . '<br>';
    //     echo 'Submitted on: ' . esc_html($saved_date['submission_date']) . '<br>';
    //     echo "</div>";

    // }
    // var_dump($form_data);

?>

<form method="POST" id="form-validation">
    <div>
        <label for="name"> Name: </label>
        <input type="text" id="name" name="user_name" />
    </div>
    <div>
        <label for="email"> Email: </label>
        <input type="email" id="email" name="user_email" />
    </div>
    <div>
        <label for="age"> Age: </label>
        <input type="number" id="age" name="user_age" />
    </div>
    <div>
        <label for="message"> Message: </label>
        <textarea id="message" name="user_message" rows="4"> </textarea>
    </div>
    <button type="submit">Send Message</button>
</form>