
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
//echo ("Hi");

if(isset($_POST['Age']))
{
//echo("Connected Successfully"); 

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
  //  echo "Database Connected";
}

$Name=$_POST['Name'];
$Enrollment=$_POST['Enrollment'];
$Mobile=$_POST['Mobile'];
$Personal_Email=$_POST['Personal_Email'];
$PU_Email=$_POST['PU_Email'];
$Age=$_POST['Age'];
$Gender=$_POST['Gender'];
$Marks=$_POST['Marks'];
$District=$_POST['District'];
$State=$_POST['State'];
$Country=$_POST['Country'];
$DOB=$_POST['DOB'];
$Course=$_POST['Course'];
$Stream=$_POST['12th_Stream'];
$Mother_Education=$_POST['Mother_Education'];
$Father_Education=$_POST['Father_Education'];
$Family_Income=$_POST['Family_Income'];
$Accommodation=$_POST['Accommodation'];
$Category=$_POST['Category'];


$Morning_bird=$_POST['Morning_bird'];
$Sexual_Orientation=$_POST['Sexual_Orientation'];
$Parties=$_POST['Parties'];
$BeachMountain=$_POST['BeachMountain'];


$Theft_of_wealth_and_property=$_POST['Theft_of_wealth_and_property'];
$Theft_or_loss_of_a_personally_valuable_possession=$_POST['Theft_or_loss_of_a_personally_valuable_possession'];
$A_major_financial_trouble_arose=$_POST['A_major_financial_trouble_arose'];
$Family_income_decreased_heavily=$_POST['Family_income_decreased_heavily'];
$Relations_with_some_family_member_got_strained=$_POST['Relations_with_some_family_member_got_strained'];
$Family_member_interfered_in_personal_matters=$_POST['Family_member_interfered_in_personal_matters'];
$Family_environment_got_tense=$_POST['Family_environment_got_tense'];
$Parents_favored_siblings=$_POST['Parents_favored_siblings'];
$A_serious_difference_arose_with_a_friend_and_neighbor=$_POST['A_serious_difference_arose_with_a_friend_and_neighbor'];
$Relations_with_an_authority=$_POST['Relations_with_an_authority'];
$Relations_with_girl_boy_friend_got_strained=$_POST['Relations_with_girl_boy_friend_got_strained'];
$Parents_did_not_trust_me_on_certain_occasions=$_POST['Parents_did_not_trust_me_on_certain_occasions'];
$People_behaved_indifferently_towards_me=$_POST['People_behaved_indifferently_towards_me'];
$People_misunderstood_me=$_POST['People_misunderstood_me'];
$Compared_to_others=$_POST['Compared_to_others'];
$Physical_beauty_diminished=$_POST['Physical_beauty_diminished'];
$Aspirations_of_my_life_remained_unfulfilled=$_POST['Aspirations_of_my_life_remained_unfulfilled'];
$I_was_not_honoured_for_the_commendable_work_I_did=$_POST['I_was_not_honoured_for_the_commendable_work_I_did'];
$I_was_blamed_for_no_fault_of_mine=$_POST['I_was_blamed_for_no_fault_of_mine'];
$Parents_scolded_or_beat=$_POST['Parents_scolded_or_beat'];
$Teacher_Scolded=$_POST['Teacher_Scolded'];
$Physical_beauty_diminished=$_POST['Physical_beauty_diminished'];
$Aspirations_of_my_life_remained_unfulfilled=$_POST['Aspirations_of_my_life_remained_unfulfilled'];
$I_was_not_honoured_for_the_commendable_work_I_did=$_POST['I_was_not_honoured_for_the_commendable_work_I_did'];
$I_was_blamed_for_no_fault_of_mine=$_POST['I_was_blamed_for_no_fault_of_mine'];
$Parents_scolded_or_beat=$_POST['Parents_scolded_or_beat'];
$Teacher_Scolded=$_POST['Teacher_Scolded'];
$My_family_was_dishonoured=$_POST['My_family_was_dishonoured'];
$Passed_exam_with_poor_marks=$_POST['Passed_exam_with_poor_marks'];
$Failed_in_examination=$_POST['Failed_in_examination'];
$Disciplinary_action_was_taken_action_against_me=$_POST['Disciplinary_action_was_taken_action_against_me'];
$A_Family_member_was_jailed=$_POST['A_Family_member_was_jailed'];
$Apprehended_for_a_simple_breach_of_law=$_POST['Apprehended_for_a_simple_breach_of_law'];
$A_close_friend_died=$_POST['A_close_friend_died'];
$A_close_family_member_died=$_POST['A_close_family_member_died'];
$A_pet_died=$_POST['A_pet_died'];
$A_relative_died=$_POST['A_relative_died'];
$A_family_member_was_missing=$_POST['A_family_member_was_missing'];
$Separated_from_someone_near_and_dear=$_POST['Separated_from_someone_near_and_dear'];
$Engagement_was_broken=$_POST['Engagement_was_broken'];
$Could_not_marry_the_person_I_loved=$_POST['Could_not_marry_the_person_I_loved'];
$Family_members_frequently_got_ill=$_POST['Family_members_frequently_got_ill'];
$A_family_member_was_admitted_to_the_hospital=$_POST['A_family_member_was_admitted_to_the_hospital'];
$A_family_member_developed_a_mental_illness=$_POST['A_family_member_developed_a_mental_illness'];
$A_close_friend_relative_developed_a_serious_disease=$_POST['A_close_friend_relative_developed_a_serious_disease'];
$Major_deterioration_in_health_of_a_family_member=$_POST['Major_deterioration_in_health_of_a_family_member'];
$Started_living_at_a_friends_relatives_place=$_POST['Started_living_at_a_friends_relatives_place'];
$Started_living_in_a_hard_room=$_POST['Started_living_in_a_hard_room'];
$Major_decrease_in_outings_and_social_activities=$_POST['Major_decrease_in_outings_and_social_activities'];
$Appeared_in_exam_despite_ill_health=$_POST['Appeared_in_exam_despite_ill_health'];
$Could_not_appear_in_exam_due_to_illness_or_some_other_reason=$_POST['Could_not_appear_in_exam_due_to_illness_or_some_other_reason'];
$I_had_to_choose_a_subject_I_was_not_interested_in=$_POST['I_had_to_choose_a_subject_I_was_not_interested_in'];
$The_course_was_not_completed_in_the_class=$_POST['The_course_was_not_completed_in_the_class'];
$Could_not_secure_admission_in_an_important_class_or_course=$_POST['Could_not_secure_admission_in_an_important_class_or_course'];
$Indiscipline_increased_in_the_university=$_POST['Indiscipline_increased_in_the_university'];
$The_teacher_acted_partially=$_POST['The_teacher_acted_partially'];
$I_had_inconvenience_in_finding_means_of_conveyance_to_the_univer=$_POST['I_had_inconvenience_in_finding_means_of_conveyance_to_the_univer'];
$Important_books_are_not_available_in_the_library=$_POST['Important_books_are_not_available_in_the_library'];
$Adequate_facilities_are_not_available_in_the_laboratory=$_POST['Adequate_facilities_are_not_available_in_the_laboratory'];
$Neighbourhood_environment_interferes_in_studies=$_POST['Neighbourhood_environment_interferes_in_studies'];
$Family_environment_interferes_in_studies=$_POST['Family_environment_interferes_in_studies'];
$Lectures_are_in_comprehensible=$_POST['Lectures_are_in_comprehensible'];
$I_do_not_get_adequate_time_for_studies=$_POST['I_do_not_get_adequate_time_for_studies'];
$Exams_are_held_late=$_POST['Exams_are_held_late'];
$My_father_mother_got_involved_in_an_extramarital_relationship=$_POST['My_father_mother_got_involved_in_an_extramarital_relationship'];
$I_could_not_buy_the_expensive_bike_car_my_friend_has_bought=$_POST['I_could_not_buy_the_expensive_bike_car_my_friend_has_bought'];
$My_friend_has_become_more_popular_amongst_the_opposite_sex=$_POST['My_friend_has_become_more_popular_amongst_the_opposite_sex'];
$I_have_been_sexually_abused=$_POST['I_have_been_sexually_abused'];
$My_parents_are_separated=$_POST['My_parents_are_separated'];
$I_have_to_accept_a_step_parent_at_this_stage=$_POST['I_have_to_accept_a_step_parent_at_this_stage'];



$SCORE=$Theft_of_wealth_and_property+$Theft_or_loss_of_a_personally_valuable_possession+$A_major_financial_trouble_arose +$Family_income_decreased_heavily+$Relations_with_some_family_member_got_strained 
+$Family_member_interfered_in_personal_matters+$Family_environment_got_tense +$Parents_favored_siblings 
+$A_serious_difference_arose_with_a_friend_and_neighbor+$Relations_with_an_authority +$Relations_with_girl_boy_friend_got_strained+$Parents_did_not_trust_me_on_certain_occasions 
+$People_behaved_indifferently_towards_me+$People_misunderstood_me +$Compared_to_others 
+$Physical_beauty_diminished+$Aspirations_of_my_life_remained_unfulfilled+$I_was_not_honoured_for_the_commendable_work_I_did+$I_was_blamed_for_no_fault_of_mine+$Parents_scolded_or_beat +$Teacher_Scolded+$Physical_beauty_diminished+$Aspirations_of_my_life_remained_unfulfilled 
+$I_was_not_honoured_for_the_commendable_work_I_did+$I_was_blamed_for_no_fault_of_mine 
+$Parents_scolded_or_beat+$Teacher_Scolded+$My_family_was_dishonoured +$Passed_exam_with_poor_marks 
+$Failed_in_examination+$Disciplinary_action_was_taken_action_against_me 
+$A_Family_member_was_jailed+$Apprehended_for_a_simple_breach_of_law 
+$A_close_friend_died+$A_close_family_member_died 
+$A_pet_died +$A_relative_died+$A_family_member_was_missing 
+$Separated_from_someone_near_and_dear +$Engagement_was_broken +$Could_not_marry_the_person_I_loved 
+$Family_members_frequently_got_ill+$A_family_member_was_admitted_to_the_hospital 
+$A_family_member_developed_a_mental_illness+$A_close_friend_relative_developed_a_serious_disease 
+$Major_deterioration_in_health_of_a_family_member+$Started_living_at_a_friends_relatives_place 
+$Started_living_in_a_hard_room+$Major_decrease_in_outings_and_social_activities 
+$Appeared_in_exam_despite_ill_health+$Could_not_appear_in_exam_due_to_illness_or_some_other_reason 
+$I_had_to_choose_a_subject_I_was_not_interested_in+$The_course_was_not_completed_in_the_class +$Could_not_secure_admission_in_an_important_class_or_course+$Indiscipline_increased_in_the_university +$I_had_inconvenience_in_finding_means_of_conveyance_to_the_univer+$Important_books_are_not_available_in_the_library 
+$Adequate_facilities_are_not_available_in_the_laboratory+$Neighbourhood_environment_interferes_in_studies 
+$Family_environment_interferes_in_studies+$Lectures_are_in_comprehensible +$I_do_not_get_adequate_time_for_studies 
+$Exams_are_held_late +$My_father_mother_got_involved_in_an_extramarital_relationship
+$I_could_not_buy_the_expensive_bike_car_my_friend_has_bought+$My_friend_has_become_more_popular_amongst_the_opposite_sex+$I_have_been_sexually_abused+$My_parents_are_separated +$I_have_to_accept_a_step_parent_at_this_stage;


if($Gender=='Male' && $SCORE>=204)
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

$sql="INSERT into Stress (Name,Enrollment_Number,Mobile_Number,Personal_Mail_ID,Parul_EmailID,Age,Gender,Marks,District,State,Country,DOB,Course,Stream,Mother_Education,Father_Education,Family_Income,Accommodation,Category,Morning_bird,Sexual_Orientation,Parties,BeachMountain,Theft_of_wealth_and_property,Theft_or_loss_of_a_personally_valuable_possession,A_major_financial_trouble_arose,Family_income_decreased_heavily,Relations_with_some_family_member_got_strained,Family_member_interfered_in_personal_matters,Family_environment_got_tense,Parents_favored_siblings,A_serious_difference_arose_with_a_friend_and_neighbor,Relations_with_an_authority,Relations_with_girl_boy_friend_got_strained,Parents_did_not_trust_me_on_certain_occasions,People_behaved_indifferently_towards_me,People_misunderstood_me,Compared_to_others,Physical_beauty_diminished,Aspirations_of_my_life_remained_unfulfilled,I_was_not_honoured_for_the_commendable_work_I_did,I_was_blamed_for_no_fault_of_mine,Parents_scolded_or_beat,Teacher_Scolded,My_family_was_dishonoured,Passed_exam_with_poor_marks,Failed_in_examination,Disciplinary_action_was_taken_action_against_me,A_Family_member_was_jailed,Apprehended_for_a_simple_breach_of_law,A_close_friend_died,A_close_family_member_died,A_pet_died,A_relative_died,A_family_member_was_missing,Separated_from_someone_near_and_dear,Engagement_was_broken,Could_not_marry_the_person_I_loved,Family_members_frequently_got_ill,A_family_member_was_admitted_to_the_hospital,A_family_member_developed_a_mental_illness,A_close_friend_relative_developed_a_serious_disease,Major_deterioration_in_health_of_a_family_member,Started_living_at_a_friends_relatives_place,Started_living_in_a_hard_room,Major_decrease_in_outings_and_social_activities,Appeared_in_exam_despite_ill_health,Could_not_appear_in_exam_due_to_illness_or_some_other_reason,I_had_to_choose_a_subject_I_was_not_interested_in,The_course_was_not_completed_in_the_class,Could_not_secure_admission_in_an_important_class_or_course,Indiscipline_increased_in_the_university,The_teacher_acted_partially,I_had_inconvenience_in_finding_means_of_conveyance_to_the_univer,Important_books_are_not_available_in_the_library,Adequate_facilities_are_not_available_in_the_laboratory,Neighbourhood_environment_interferes_in_studies,Family_environment_interferes_in_studies,Lectures_are_in_comprehensible,I_do_not_get_adequate_time_for_studies,Exams_are_held_late,My_father_mother_got_involved_in_an_extramarital_relationship,I_could_not_buy_the_expensive_bike_car_my_friend_has_bought,My_friend_has_become_more_popular_amongst_the_opposite_sex,I_have_been_sexually_abused,My_parents_are_separated,I_have_to_accept_a_step_parent_at_this_stage,SCORE,Analysis) VALUES ('$Name','$Enrollment',$Mobile,'$Personal_Email','$PU_Email',$Age,'$Gender','$Marks','$District','$State','$Country','$DOB','$Course','$Stream','$Mother_Education','$Father_Education','$Family_Income','$Accommodation','$Category','$Morning_bird','$Sexual_Orientation','$Parties','$BeachMountain','$Theft_of_wealth_and_property','$Theft_or_loss_of_a_personally_valuable_possession','$A_major_financial_trouble_arose','$Family_income_decreased_heavily','$Relations_with_some_family_member_got_strained','$Family_member_interfered_in_personal_matters','$Family_environment_got_tense','$Parents_favored_siblings','$A_serious_difference_arose_with_a_friend_and_neighbor','$Relations_with_an_authority','$Relations_with_girl_boy_friend_got_strained','$Parents_did_not_trust_me_on_certain_occasions','$People_behaved_indifferently_towards_me','$People_misunderstood_me','$Compared_to_others','$Physical_beauty_diminished','$Aspirations_of_my_life_remained_unfulfilled','$I_was_not_honoured_for_the_commendable_work_I_did','$I_was_blamed_for_no_fault_of_mine','$Parents_scolded_or_beat','$Teacher_Scolded','$My_family_was_dishonoured','$Passed_exam_with_poor_marks','$Failed_in_examination','$Disciplinary_action_was_taken_action_against_me','$A_Family_member_was_jailed','$Apprehended_for_a_simple_breach_of_law','$A_close_friend_died','$A_close_family_member_died','$A_pet_died','$A_relative_died','$A_family_member_was_missing','$Separated_from_someone_near_and_dear','$Engagement_was_broken','$Could_not_marry_the_person_I_loved','$Family_members_frequently_got_ill','$A_family_member_was_admitted_to_the_hospital','$A_family_member_developed_a_mental_illness','$A_close_friend_relative_developed_a_serious_disease','$Major_deterioration_in_health_of_a_family_member','$Started_living_at_a_friends_relatives_place','$Started_living_in_a_hard_room','$Major_decrease_in_outings_and_social_activities','$Appeared_in_exam_despite_ill_health','$Could_not_appear_in_exam_due_to_illness_or_some_other_reason','$I_had_to_choose_a_subject_I_was_not_interested_in','$The_course_was_not_completed_in_the_class','$Could_not_secure_admission_in_an_important_class_or_course','$Indiscipline_increased_in_the_university','$The_teacher_acted_partially','$I_had_inconvenience_in_finding_means_of_conveyance_to_the_univer','$Important_books_are_not_available_in_the_library','$Adequate_facilities_are_not_available_in_the_laboratory','$Neighbourhood_environment_interferes_in_studies','$Family_environment_interferes_in_studies','$Lectures_are_in_comprehensible','$I_do_not_get_adequate_time_for_studies','$Exams_are_held_late','$My_father_mother_got_involved_in_an_extramarital_relationship','$I_could_not_buy_the_expensive_bike_car_my_friend_has_bought','$My_friend_has_become_more_popular_amongst_the_opposite_sex','$I_have_been_sexually_abused','$My_parents_are_separated','$I_have_to_accept_a_step_parent_at_this_stage','$SCORE','$Analysis')";

$query=mysqli_query($connect,$sql);

if($query)
{

    echo "<h3 style='text-align:justify; margin:30px;color: blue;padding: 30px;border: 10px solid salmon;border-radius: 50px;'>";
    echo "Thank you for completing the assessment! "."<img src='Images/Sunflower.png';height:'5px';width:'5px';>"."
Your responses are safe with us. To better understand your results and receive expert support, we invite you to visit <b>INSIGHT – Center for Counselling and Psychological Wellness</b> at <a href='https://maps.app.goo.gl/ctscyGndqKWHxLpY8'> RC Shah Memorial Medical Library, Parul University.</a><br><br>
Prefer to connect online: <a href='https://yourdost.com/'>Speak with a professional anytime, 24/7</a><br><br>Counselling is <b>free, safe, and fully confidential </b>- we’re here to listen, not to label. Let’s talk!";

echo " </h3>";
   // echo "Entered data";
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
