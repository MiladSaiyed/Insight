
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>InsightPU </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="images/logo.png" />
  
  <style>
     i
    {
      color: red;
    }
    :root {
      --primary: #1e3a8a;
      --accent: #facc15;
    }
    .bg-primary {
      background-color: var(--primary) !important;
    }
    .text-primary {
      color: var(--primary) !important;
    }
    .btn-primary {
      background-color: var(--primary);
      border-color: var(--primary);
    }
    .btn-primary:hover {
      background-color: #2745a6;
      border-color: #2745a6;
    }
    a:hover {
      color: var(--accent) !important;
    }
  </style>
</head>
<body style="font-family: 'Times New Roman';">

  <!-- Responsive Navbar -->
  <nav class="navbar navbar-expand-md bg-primary navbar-dark shadow" >
    <div class="container" style="font-size: 25px;">
      <img src="images/logo.png" alt="" height="120px" width="120px" >
      <a class="navbar-brand fw-bold" href="index.html">InsightPU</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Tests
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="Stress.html">Stress</a></li>
            <li><a class="dropdown-item" href="Wellness.html">Wellness</a></li>
            
          </ul>
        </li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
          <li class="nav-item"><a class="nav-link" href="login.html">LogIn/SignUp</a></li>
        </ul>
      </div>
    </div>
  </nav>


 <?php
echo ("Hi");

if(isset($_POST['I_feel_healthy_energetic_and_active']))
{
echo("Connected Successfully"); 

$server="localhost";
$username="root";
$password="";

$connect=mysqli_connect($server,$username,$password,'insightpu');

if(!$connect)
{
    die(mysqli_connect_error());
}
else
{
    echo "Database Connected";
}



$I_feel_healthy_energetic_and_active=$_POST['I_feel_healthy_energetic_and_active'];
$I_do_regular_physical_exercise=$_POST['I_do_regular_physical_exercise'];
$Meditation_is_a_part_of_my_daily_routine=$_POST['Meditation_is_a_part_of_my_daily_routine'];
$I_take_a_well_balanced_and_nutritious_diet=$_POST['I_take_a_well_balanced_and_nutritious_diet'];
$I_consider_myself_good_looking=$_POST['I_consider_myself_good_looking'];
$I_have_several_healthy_habits=$_POST['I_have_several_healthy_habits'];
$I_feel_sleepy_all_the_time=$_POST['I_feel_sleepy_all_the_time'];
$My_mouth_emits_a_bad_smell_all_the_time=$_POST['My_mouth_emits_a_bad_smell_all_the_time'];
$Most_of_the_time_I_feel_tired=$_POST['Most_of_the_time_I_feel_tired'];
$I_spend_time_on_my_interests_and_hobbies=$_POST['I_spend_time_on_my_interests_and_hobbies'];
$I_like_my_daily_routine=$_POST['I_like_my_daily_routine'];
$My_emotions_get_hurt_quickly=$_POST['My_emotions_get_hurt_quickly'];
$I_get_worried_about_petty_things=$_POST['I_get_worried_about_petty_things'];
$I_often_feel_aggrieved=$_POST['I_often_feel_aggrieved'];
$Nobody_knows_how_unhappy_I_am=$_POST['Nobody_knows_how_unhappy_I_am'];
$My_mind_remains_puzzled_all_the_time=$_POST['My_mind_remains_puzzled_all_the_time'];
$Sometimes_I_wish_to_commit_suicide=$_POST['Sometimes_I_wish_to_commit_suicide'];
$Sometimes_I_feel_disgusted_with_myself=$_POST['Sometimes_I_feel_disgusted_with_myself'];
$Most_of_the_time_I_feel_restless=$_POST['Most_of_the_time_I_feel_restless'];
$Most_of_the_time_I_do_not_take_interest_in_any_task=$_POST['Most_of_the_time_I_do_not_take_interest_in_any_task'];
$I_am_impatient_selfish_and_get_easily_bored=$_POST['I_am_impatient_selfish_and_get_easily_bored'];
$I_am_a_cheerful_boy_girl=$_POST['I_am_a_cheerful_boy_girl'];
$I_am_confident_and_independent_in_my_decisions=$_POST['I_am_confident_and_independent_in_my_decisions'];
$I_am_alert_and_able_to_cope_with_stress=$_POST['I_am_alert_and_able_to_cope_with_stress'];
$I_share_my_feelings_with_my_close_friends=$_POST['I_share_my_feelings_with_my_close_friends'];
$I_enjoy_being_with_others=$_POST['I_enjoy_being_with_others'];
$I_enjoy_attending_parties=$_POST['I_enjoy_attending_parties'];
$I_make_friends_easily=$_POST['I_make_friends_easily'];
$I_have_so_many_friends=$_POST['I_have_so_many_friends'];

$I_am_liked_by_my_class_mates=$_POST['I_am_liked_by_my_class_mates'];
$Most_of_the_time_my_friends_agree_with_me=$_POST['Most_of_the_time_my_friends_agree_with_me'];

$I_enjoy_companionship_with_my_friends_at_functions=$_POST['I_enjoy_companionship_with_my_friends_at_functions'];
$I_participate_in_volunteer_activities=$_POST['I_participate_in_volunteer_activities'];
$My_friends_and_family_trust_me=$_POST['My_friends_and_family_trust_me'];
$I_enjoy_the_beauty_of_nature=$_POST['I_enjoy_the_beauty_of_nature'];
$I_make_the_best_use_of_my_time=$_POST['I_make_the_best_use_of_my_time'];
$I_am_happy_with_my_life=$_POST['I_am_happy_with_my_life'];
$I_usually_feel_alone_most_of_the_time=$_POST['I_usually_feel_alone_most_of_the_time'];
$Sometimes_I_feel_that_nobody_likes_me=$_POST['Sometimes_I_feel_that_nobody_likes_me'];
$I_often_feel_alone_at_parties_and_picnics=$_POST['I_often_feel_alone_at_parties_and_picnics'];
$I_like_to_be_alone_rather_than_being_with_my_mates=$_POST['I_like_to_be_alone_rather_than_being_with_my_mates'];
$I_convey_my_views_without_hesitation=$_POST['I_convey_my_views_without_hesitation'];
$The_college_environment_seems_unamusing_to_me=$_POST['The_college_environment_seems_unamusing_to_me'];
$I_feel_lonely_at_college=$_POST['I_feel_lonely_at_college'];
$I_feel_depressed_while_doing_class_work=$_POST['I_feel_depressed_while_doing_class_work'];
$I_feel_like_crying_during_college_time=$_POST['I_feel_like_crying_during_college_time'];
$I_feel_burdened_by_studying=$_POST['I_feel_burdened_by_studying'];
$College_teachers_do_not_pay_attention_to_my_problems=$_POST['College_teachers_do_not_pay_attention_to_my_problems'];
$My_class_mates_often_make_fun_of_me=$_POST['My_class_mates_often_make_fun_of_me'];
$I_do_not_participate_in_most_of_the_events=$_POST['I_do_not_participate_in_most_of_the_events'];
$I_like_going_to_college=$_POST['I_like_going_to_college'];
$Interested_in_most_of_the_subjects_taught_in_my_class=$_POST['Interested_in_most_of_the_subjects_taught_in_my_class'];
$My_teachers_are_ready_to_solve_my_difficulties=$_POST['My_teachers_are_ready_to_solve_my_difficulties'];
$I_never_hesitate_while_stating_my_views_in_the_class=$_POST['I_never_hesitate_while_stating_my_views_in_the_class'];
$I_usually_accomplish_my_home_task_on_the_same_day=$_POST['I_usually_accomplish_my_home_task_on_the_same_day'];




$SCORE=$I_feel_healthy_energetic_and_active+$I_do_regular_physical_exercise+$Meditation_is_a_part_of_my_daily_routine+$I_take_a_well_balanced_and_nutritious_diet+$I_consider_myself_good_looking+$I_have_several_healthy_habits+$I_feel_sleepy_all_the_time+$My_mouth_emits_a_bad_smell_all_the_time+$Most_of_the_time_I_feel_tired+$I_spend_time_on_my_interests_and_hobbies+$I_like_my_daily_routine+$My_emotions_get_hurt_quickly+$I_get_worried_about_petty_things+$I_often_feel_aggrieved+$Nobody_knows_how_unhappy_I_am+$My_mind_remains_puzzled_all_the_time+$Sometimes_I_wish_to_commit_suicide+$Sometimes_I_feel_disgusted_with_myself+$Most_of_the_time_I_feel_restless+$Most_of_the_time_I_do_not_take_interest_in_any_task+$I_am_impatient_selfish_and_get_easily_bored+$I_am_a_cheerful_boy_girl+$I_am_confident_and_independent_in_my_decisions+$I_am_alert_and_able_to_cope_with_stress+$I_share_my_feelings_with_my_close_friends+$I_enjoy_being_with_others+$I_enjoy_attending_parties+$I_make_friends_easily+$I_have_so_many_friends+$I_am_liked_by_my_class_mates+$Most_of_the_time_my_friends_agree_with_me+$I_enjoy_companionship_with_my_friends_at_functions+$I_participate_in_volunteer_activities+$My_friends_and_family_trust_me+$I_enjoy_the_beauty_of_nature+$I_make_the_best_use_of_my_time+$I_am_happy_with_my_life+$I_usually_feel_alone_most_of_the_time+$Sometimes_I_feel_that_nobody_likes_me+$I_often_feel_alone_at_parties_and_picnics+$I_like_to_be_alone_rather_than_being_with_my_mates+$I_convey_my_views_without_hesitation+$The_college_environment_seems_unamusing_to_me+$I_feel_lonely_at_college+$I_feel_depressed_while_doing_class_work+$I_feel_like_crying_during_college_time+$I_feel_burdened_by_studying+$College_teachers_do_not_pay_attention_to_my_problems+$My_class_mates_often_make_fun_of_me+$I_do_not_participate_in_most_of_the_events+$I_like_going_to_college+$Interested_in_most_of_the_subjects_taught_in_my_class+$My_teachers_are_ready_to_solve_my_difficulties+$I_never_hesitate_while_stating_my_views_in_the_class+$I_usually_accomplish_my_home_task_on_the_same_day;

/*if($Gender=='Male' && $SCORE>=204)
{
  $Analysis='Very High Stress';
}

else if($Gender=='Female' && $SCORE>=210)
{
  $Analysis='Very High Stress';
}

else if($Gender=='Female' && $SCORE>=203)
{
  $Analysis='High Stress';
}

else if($Gender=='Male' && $SCORE>=192)
{
  $Analysis='High Stress';
}

else if($Gender=='Female' && $SCORE>=199)
{
  $Analysis='Moderate Stress';
}

else if($Gender=='Male' && $SCORE>=186)
{
  $Analysis='Moderate Stress';
}

else if($Gender=='Female' && $SCORE>=197)
{
  $Analysis='Low Stress';
}

else if($Gender=='Male' && $SCORE>=180)
{
  $Analysis='Low Stress';
}

/*else if($Gender=='Male' && $SCORE<180)
{
  $Analysis='Less Stress';
}

else if($Gender=='Female' && $SCORE<197)
{
  $Analysis='Less Stress';
}*/

echo $sql="INSERT into wellness (I_feel_healthy_energetic_and_active,I_do_regular_physical_exercise,Meditation_is_a_part_of_my_daily_routine,I_take_a_well_balanced_and_nutritious_diet,I_consider_myself_good_looking,I_have_several_healthy_habits,I_feel_sleepy_all_the_time,My_mouth_emits_a_bad_smell_all_the_time,Most_of_the_time_I_feel_tired,I_spend_time_on_my_interests_and_hobbies,I_like_my_daily_routine,My_emotions_get_hurt_quickly,I_get_worried_about_petty_things,I_often_feel_aggrieved,Nobody_knows_how_unhappy_I_am,My_mind_remains_puzzled_all_the_time,Sometimes_I_wish_to_commit_suicide,Sometimes_I_feel_disgusted_with_myself,Most_of_the_time_I_feel_restless,Most_of_the_time_I_do_not_take_interest_in_any_task,I_am_impatient_selfish_and_get_easily_bored,I_am_a_cheerful_boy_girl,I_am_confident_and_independent_in_my_decisions,I_am_alert_and_able_to_cope_with_stress,I_share_my_feelings_with_my_close_friends,I_enjoy_being_with_others,I_enjoy_attending_parties,I_make_friends_easily,I_have_so_many_friends,I_am_liked_by_my_class_mates,Most_of_the_time_my_friends_agree_with_me,I_enjoy_companionship_with_my_friends_at_functions,I_participate_in_volunteer_activities,My_friends_and_family_trust_me,I_enjoy_the_beauty_of_nature,I_make_the_best_use_of_my_time,I_am_happy_with_my_life,I_usually_feel_alone_most_of_the_time,Sometimes_I_feel_that_nobody_likes_me,I_often_feel_alone_at_parties_and_picnics,I_like_to_be_alone_rather_than_being_with_my_mates,I_convey_my_views_without_hesitation,The_college_environment_seems_unamusing_to_me,I_feel_lonely_at_college,I_feel_depressed_while_doing_class_work,I_feel_like_crying_during_college_time,I_feel_burdened_by_studying,College_teachers_do_not_pay_attention_to_my_problems,My_class_mates_often_make_fun_of_me,I_do_not_participate_in_most_of_the_events,I_like_going_to_college,Interested_in_most_of_the_subjects_taught_in_my_class,My_teachers_are_ready_to_solve_my_difficulties,I_never_hesitate_while_stating_my_views_in_the_class,I_usually_accomplish_my_home_task_on_the_same_day,SCORE,ANALYSIS) VALUES ('$I_feel_healthy_energetic_and_active','$I_do_regular_physical_exercise','$Meditation_is_a_part_of_my_daily_routine','$I_take_a_well_balanced_and_nutritious_diet','$I_consider_myself_good_looking','$I_have_several_healthy_habits','$I_feel_sleepy_all_the_time','$My_mouth_emits_a_bad_smell_all_the_time','$Most_of_the_time_I_feel_tired','$I_spend_time_on_my_interests_and_hobbies','$I_like_my_daily_routine','$My_emotions_get_hurt_quickly','$I_get_worried_about_petty_things','$I_often_feel_aggrieved','$Nobody_knows_how_unhappy_I_am','$My_mind_remains_puzzled_all_the_time','$Sometimes_I_wish_to_commit_suicide','$Sometimes_I_feel_disgusted_with_myself','$Most_of_the_time_I_feel_restless','$Most_of_the_time_I_do_not_take_interest_in_any_task','$I_am_impatient_selfish_and_get_easily_bored','$I_am_a_cheerful_boy_girl','$I_am_confident_and_independent_in_my_decisions','$I_am_alert_and_able_to_cope_with_stress','$I_share_my_feelings_with_my_close_friends','$I_enjoy_being_with_others','$I_enjoy_attending_parties','$I_make_friends_easily','$I_have_so_many_friends','$I_am_liked_by_my_class_mates','$Most_of_the_time_my_friends_agree_with_me','$I_enjoy_companionship_with_my_friends_at_functions','$I_participate_in_volunteer_activities','$My_friends_and_family_trust_me','$I_enjoy_the_beauty_of_nature','$I_make_the_best_use_of_my_time','$I_am_happy_with_my_life','$I_usually_feel_alone_most_of_the_time','$Sometimes_I_feel_that_nobody_likes_me','$I_often_feel_alone_at_parties_and_picnics','$I_like_to_be_alone_rather_than_being_with_my_mates','$I_convey_my_views_without_hesitation','$The_college_environment_seems_unamusing_to_me','$I_feel_lonely_at_college','$I_feel_depressed_while_doing_class_work','$I_feel_like_crying_during_college_time','$I_feel_burdened_by_studying','$College_teachers_do_not_pay_attention_to_my_problems','$My_class_mates_often_make_fun_of_me','$I_do_not_participate_in_most_of_the_events','$I_like_going_to_college','$Interested_in_most_of_the_subjects_taught_in_my_class','$My_teachers_are_ready_to_solve_my_difficulties','$I_never_hesitate_while_stating_my_views_in_the_class','$I_usually_accomplish_my_home_task_on_the_same_day','$SCORE')";

$query=mysqli_query($connect,$sql);

if($query)
{

    echo "<h3 style='text-align:justify; margin:30px;color: blue;padding: 30px;border: 10px solid salmon;border-radius: 50px;'>";
    echo "Thank you for completing the assessment! "."<img src='Images/Sunflower.png';height:'5px';width:'5px';>"."
Your responses are safe with us. To better understand your results and receive expert support, we invite you to visit <b>INSIGHT – Center for Counselling and Psychological Wellness</b> at <a href='https://maps.app.goo.gl/ctscyGndqKWHxLpY8'> RC Shah Memorial Medical Library, Parul University.</a><br><br>
Prefer to connect online: <a href='https://yourdost.com/'>Speak with a professional anytime, 24/7</a><br><br>Counselling is <b>free, safe, and fully confidential </b>- we’re here to listen, not to label. Let’s talk!";

echo " </h3>";
    echo "Entered data";
}
else
{
    echo "Something is wrong";
   
}

}


?>
 
  <!-- Footer -->
  <footer class="bg-primary text-white pt-5 pb-3">
    <div class="container">
      <div class="row text-start">
        <div class="col-md-4 mb-4">
          <h5 class="fw-bold">InsightPU</h5>
          <p>Your partner in emotional well-being and self-discovery.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h6 class="fw-bold mb-2">Quick Links</h6>
          <ul class="list-unstyled">
            <li><a href="about.html" class="text-white text-decoration-none">About Us</a></li>
            <li><a href="contact.html" class="text-white text-decoration-none">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-4">
          <h6 class="fw-bold mb-2">Follow Us</h6>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Instagram</a></li>
            <li><a href="#" class="text-white text-decoration-none">YouTube</a></li>
            <li><a href="#" class="text-white text-decoration-none">LinkedIn</a></li>
          </ul>
        </div>
      </div>
      <div class="text-center mt-4 small text-light">&copy; 2025 InsightPU. All rights reserved.</div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
